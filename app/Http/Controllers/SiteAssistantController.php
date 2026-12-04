<?php

namespace App\Http\Controllers;

use App\Services\OpenRouterService;
use App\Models\Stock;
use Illuminate\Http\Request;

class SiteAssistantController extends Controller
{
    protected OpenRouterService $ai;

    public function __construct(OpenRouterService $ai)
    {
        $this->ai = $ai;
    }

    /**
     * Answer a site-navigation / importing question from the global chat widget.
     */
    public function ask(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:2000',
            'history' => 'sometimes|array|max:20',
            'history.*.role' => 'required|string|in:user,assistant',
            'history.*.content' => 'required|string|max:2000',
            'page' => 'sometimes|nullable|string|max:200',
        ]);

        $message = trim($validated['message']);
        if ($message === '') {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a question.',
            ], 422);
        }

        $history = $validated['history'] ?? [];
        $page = (string) ($validated['page'] ?? '');
        if ($page !== '') {
            // Only keep the path portion so users can never inject a full URL.
            $page = parse_url($page, PHP_URL_PATH) ?: '';
            $page = mb_substr($page, 0, 200);
        }

        try {
            $snapshot = $this->siteSnapshot();
            $root = rtrim($request->getSchemeAndHttpHost(), '/');
            $snapshot['site_root'] = $root;
            $snapshot['import_rates'] = $this->destinationRates($message);
            $snapshot['matched_vehicles'] = $this->matchingVehicles($message, $root);

            $intent = $this->classifyIntent($message);
            $lookup = null;

            // Stock/specs we hold are answered from the database. Published facts the database
            // has no column for (fuel economy, engine specs, ratings, reviews) go to the web.
            // "mixed" is deliberately not searched up front: the local half is usually enough,
            // and a metered web lookup is only paid for when the guide actually refuses.
            if ($intent === 'web') {
                $lookup = $this->webLookup($message, $snapshot);
            }

            if ($intent === 'web') {
                if ($lookup === null) {
                    return response()->json([
                        'success' => true,
                        'data' => [
                            'answer' => $this->webFailureAnswer($snapshot),
                            'meta' => ['source' => 'web_unavailable'],
                        ],
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'data' => [
                        'answer' => $this->composeWebAnswer($lookup, $snapshot, $message),
                        'meta' => [
                            'source' => 'web',
                            'provider' => $lookup['provider'] ?? 'web',
                            'domains' => $lookup['domains'] ?? [],
                        ],
                    ],
                ]);
            }

            $answer = $this->ai->siteGuideChat($message, $history, $page, $snapshot);
            $meta = ['source' => 'site'];

            // The local guide has no data for this and the question is not about our stock:
            // escalate to the web once instead of leaving the refusal as the final answer.
            if ($lookup === null && $this->looksLikeRefusal($answer)) {
                $lookup = $this->webLookup($message, $snapshot);
                if ($lookup !== null) {
                    $answer = $this->composeWebAnswer($lookup, $snapshot, $message);
                    $meta = [
                        'source' => 'web',
                        'provider' => $lookup['provider'] ?? 'web',
                        'domains' => $lookup['domains'] ?? [],
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'answer' => $answer,
                    'meta' => $meta,
                ],
            ]);
        } catch (\Throwable $e) {
            report($e);

            $status = $e->getCode() === 429 ? 429 : 503;
            $msg = config('app.debug') && $status === 429
                ? 'The assistant is busy right now. Please try again in a moment.'
                : 'The AI guide is temporarily unavailable. Please try again shortly.';

            return response()->json([
                'success' => false,
                'message' => $msg,
            ], $status);
        }
    }

    /**
     * Route a question to the right source.
     *
     * - "local": our own stock, prices, listings and site navigation. The database answers.
     * - "web":   published knowledge we have no column for (fuel economy, engine specs,
     *            reliability, safety ratings, reviews, model-year facts).
     * - "mixed": neither signal dominates, so the local guide answers first and the caller
     *            escalates to the web only if it refuses. This keeps free-tier calls down.
     */
    protected function classifyIntent(string $message): string
    {
        $text = ' ' . mb_strtolower(preg_replace('/\s+/u', ' ', $message)) . ' ';

        $webMarkers = [
            'fuel average', 'fuel economy', 'fuel consumption', 'mileage of', 'kmpl', 'km/l', 'km per litre', 'mpg',
            'consumption per', 'engine spec', 'engine size', 'cc ', 'horsepower', ' bhp', 'torque',
            'transmission type', 'gearbox', 'top speed', 'acceleration', 'boot space', 'fuel tank', 'tank capacity',
            'seating capacity', 'ground clearance', 'dimensions', 'weight of', 'reliability', 'reliable', 'common problem',
            'problems with', 'safety rating', 'star rating', 'ncap', 'review', 'reviews', 'versus', ' vs ', 'compare',
            'specification', 'specs', 'what is the', 'how much does it', 'is it good', 'does it have', 'when was',
            'model year', 'generation', 'turbo', 'hybrid', 'petrol', 'diesel',
        ];

        $localMarkers = [
            'in stock', 'your stock', 'available', 'availability', 'do you have', 'you have', 'listings', 'listing',
            'for sale', 'buy', 'selling', 'price list', 'your price', 'your cars', 'your site', 'on your site',
            'how do i', 'how to', 'where do i', 'where can i', 'which page', 'what page', 'can i find',
            'import cost', 'landed cost', 'duty', 'customs', 'shipping to', 'freight', 'quote', 'contact',
            'auction', 'how many cars', 'how many vehicles', 'cheapest', 'deal', 'deals', 'under ', 'budget',
        ];

        $web = 0;
        foreach ($webMarkers as $marker) {
            if (str_contains($text, $marker)) {
                $web++;
            }
        }

        $local = 0;
        foreach ($localMarkers as $marker) {
            if (str_contains($text, $marker)) {
                $local++;
            }
        }

        // "Do you have a Raize and what is its fuel average" has both; the local guide can
        // answer the stock half, and the refusal-escalation covers the rest.
        if ($web === 0) {
            return 'local';
        }
        if ($web >= 1 && $local === 0) {
            return 'web';
        }

        return 'mixed';
    }

    /**
     * Did the local guide just say it has no data? Used to decide whether an extra web
     * lookup is worth a provider call.
     */
    protected function looksLikeRefusal(string $answer): bool
    {
        $text = mb_strtolower(mb_substr($answer, 0, 600));

        $needles = [
            'i cannot provide', "i can't provide", 'i can not provide', 'i do not have', "i don't have",
            'i have no', 'i cannot confirm', "i can't confirm", 'i cannot verify', "i can't verify",
            'unable to provide', 'unable to confirm', 'no information', 'not in my data', 'current data',
            'my data does', 'i cannot access', 'i do not know', "i don't know", 'not available in my',
            'i cannot look', 'no real-time', 'as an ai',
        ];

        foreach ($needles as $needle) {
            if (str_contains($text, $needle)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Cached, budget-capped web lookup. Returns null whenever no provider could answer, so
     * the caller can say so plainly instead of inventing a figure.
     *
     * @param array<string, mixed> $snapshot
     * @return array{answer: string, domains: array<int, string>, provider: string}|null
     */
    protected function webLookup(string $message, array $snapshot): ?array
    {
        $query = $this->normalizeQuery($message);
        if ($query === '') {
            return null;
        }

        $cacheKey = 'ai_web_lookup_v1_' . md5($query);
        $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
        if (is_array($cached) && trim((string) ($cached['answer'] ?? '')) !== '') {
            return $cached;
        }

        $limit = (int) config('openrouter.web_daily_limit', 40);
        if ($limit > 0) {
            $counterKey = 'ai_web_count_' . now()->toDateString();
            $today = (int) \Illuminate\Support\Facades\Cache::get($counterKey, 0);

            if ($today >= $limit) {
                \Illuminate\Support\Facades\Log::info('Web lookup skipped: daily limit reached.', [
                    'calls' => $today,
                    'limit' => $limit,
                ]);

                return null;
            }

            if (!\Illuminate\Support\Facades\Cache::has($counterKey)) {
                \Illuminate\Support\Facades\Cache::put($counterKey, 0, now()->addDays(2));
            }
            \Illuminate\Support\Facades\Cache::increment($counterKey);
        }

        try {
            $result = $this->ai->webGuideAnswer($message, $this->webContext($snapshot));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Web lookup failed: ' . redact_ai_secrets($e->getMessage()));

            return null;
        }

        if (!is_array($result) || trim((string) ($result['answer'] ?? '')) === '') {
            return null;
        }

        $hours = max(1, (int) config('openrouter.web_cache_hours', 24));
        \Illuminate\Support\Facades\Cache::put($cacheKey, $result, now()->addHours($hours));

        return $result;
    }

    /**
     * Normalised lookup key: case, punctuation and spacing variants of one question must not
     * each cost a search. Bounded so a long paste cannot mint an unbounded key space.
     */
    protected function normalizeQuery(string $message): string
    {
        $text = mb_strtolower($message);
        $text = (string) preg_replace('/[^\p{L}\p{N}]+/u', ' ', $text);
        $text = trim((string) preg_replace('/\s+/u', ' ', $text));

        return mb_substr($text, 0, 160);
    }

    /**
     * Short, factual brief so the web model knows what BWAGEN is without being told to sell.
     *
     * @param array<string, mixed> $snapshot
     */
    protected function webContext(array $snapshot): string
    {
        $brands = [];
        foreach (array_slice(array_keys((array) ($snapshot['makes'] ?? [])), 0, 12) as $make) {
            $brands[] = (string) $make;
        }

        return 'BWAGEN is a marketplace for importing used Japanese vehicles. Stock prices are FOB USD.'
            . (empty($snapshot['vehicles']) ? '' : ' Listed vehicles right now: ' . (int) $snapshot['vehicles'] . '.')
            . ($brands === [] ? '' : ' Brands listed: ' . implode(', ', $brands) . '.');
    }

    /**
     * Final web answer: figures + sources + market caveat enforced server-side, plus an
     * internal link so the visitor still lands on BWAGEN pages. External URLs stay text.
     *
     * @param array{answer: string, domains?: array<int, string>, provider?: string} $lookup
     * @param array<string, mixed> $snapshot
     */
    protected function composeWebAnswer(array $lookup, array $snapshot, string $message): string
    {
        $answer = trim((string) ($lookup['answer'] ?? ''));
        $domains = array_slice(array_values(array_filter((array) ($lookup['domains'] ?? []), 'is_string')), 0, 4);

        if ($domains !== [] && !preg_match('/\bsources?\s*:/i', $answer)) {
            $answer .= "\n\nSource: " . implode(', ', $domains) . '.';
        }

        if (!preg_match('/\bvar(?:y|ies|ied)\b/i', $answer)) {
            $answer .= "\n\nFigures vary by market, trim, drivetrain and testing cycle, so confirm them with an official local source.";
        }

        $answer .= "\n\n" . $this->internalPointer($snapshot, $message);

        return $answer;
    }

    /**
     * What to say when the lookup path produced nothing. Never guess a number.
     *
     * @param array<string, mixed> $snapshot
     */
    protected function webFailureAnswer(array $snapshot): string
    {
        return "I couldn't verify that online just now, and I don't want to guess a figure.\n\n"
            . $this->internalPointer($snapshot, '')
            . "\n\nTry again in a moment, or ask about a car we list and I can answer from our stock.";
    }

    /**
     * A closing line with an allowlisted internal link: the detail page when our stock really
     * contains the model that was asked about, otherwise the listings page.
     *
     * @param array<string, mixed> $snapshot
     */
    protected function internalPointer(array $snapshot, string $message): string
    {
        $matched = array_values(array_filter(
            (array) ($snapshot['matched_vehicles'] ?? []),
            fn ($v): bool => is_array($v) && !empty($v['path'])
        ));

        if ($matched !== [] && $message !== '') {
            // Only link a car whose model name actually appears in the question, so a web
            // answer about one model never turns into a card for an unrelated one.
            $tokens = $this->questionTokens($message);
            foreach ($matched as $vehicle) {
                $name = mb_strtolower((string) ($vehicle['name'] ?? ''));
                foreach ($tokens as $token) {
                    if ($token !== '' && $name !== '' && str_contains($name, $token)) {
                        return 'We do list this model: **' . $vehicle['name'] . '** — [View details](' . $vehicle['path'] . ')';
                    }
                }
            }
        }

        return 'Browse what we have in stock: [Browse all cars](/listings)';
    }

    /**
     * Distinctive lowercase words of a question (length > 3, generic fillers dropped).
     *
     * @return array<int, string>
     */
    protected function questionTokens(string $message): array
    {
        $stop = [
            'what', 'when', 'where', 'which', 'how', 'does', 'about', 'with', 'from', 'your', 'the', 'and',
            'for', 'any', 'can', 'tell', 'please', 'fuel', 'avg', 'average', 'mileage', 'spec', 'specs',
            'specification', 'consumption', 'economy', 'rating', 'review', 'price', 'kmpl', 'mpg', 'is',
            'it', 'of', 'to', 'in', 'a', 'an', 'are', 'was', 'were', 'you', 'we', 'have', 'this', 'that',
            'good', 'much', 'get', 'car', 'cars', 'vehicle', 'vehicles', 'model', 'engine', 'tank',
        ];

        $tokens = [];
        foreach (preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($message)) ?: [] as $word) {
            $word = trim((string) $word);
            if (mb_strlen($word) > 3 && !in_array($word, $stop, true) && !in_array($word, $tokens, true)) {
                $tokens[] = $word;
            }
        }

        return $tokens;
    }

    /**
     * Find live stock that matches what the user asked for (brand, model,
     * body style, fuel, transmission, steering, year or budget) so the guide
     * can link straight to the vehicle detail pages.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function matchingVehicles(string $message, string $root, int $limit = 6): array
    {
        try {
            $text = mb_strtolower($message);
            $query = Stock::query()
                ->with(['make', 'model'])
                ->where('status', 1);

            $hasFilter = false;
            $sortAsc = false;

            // Brand, then narrow by model when one of this brand's models is named too.
            $makeNames = Stock::query()
                ->leftJoin('makes', 'makes.id', '=', 'stocks.make_id')
                ->whereNotNull('makes.name')
                ->distinct()
                ->pluck('makes.name');

            $matchedMakes = [];
            foreach ($makeNames as $name) {
                if ($this->mentions($text, (string) $name)) {
                    $matchedMakes[] = $name;
                }
            }

            if (!empty($matchedMakes)) {
                $query->whereHas('make', function ($q) use ($matchedMakes) {
                    $q->whereIn('name', $matchedMakes);
                });
                $hasFilter = true;

                $modelNames = Stock::query()
                    ->leftJoin('makes', 'makes.id', '=', 'stocks.make_id')
                    ->leftJoin('models', 'models.id', '=', 'stocks.model_id')
                    ->whereIn('makes.name', $matchedMakes)
                    ->whereNotNull('models.name')
                    ->distinct()
                    ->pluck('models.name');

                $matchedModels = [];
                foreach ($modelNames as $name) {
                    if (mb_strlen((string) $name) >= 4 && $this->mentions($text, (string) $name)) {
                        $matchedModels[] = $name;
                    }
                }
                if (!empty($matchedModels)) {
                    $query->whereHas('model', function ($q) use ($matchedModels) {
                        $q->whereIn('name', $matchedModels);
                    });
                }
            } else {
                $modelNames = Stock::query()
                    ->leftJoin('models', 'models.id', '=', 'stocks.model_id')
                    ->whereNotNull('models.name')
                    ->distinct()
                    ->pluck('models.name');

                $matchedModels = [];
                foreach ($modelNames as $name) {
                    if (mb_strlen((string) $name) >= 4 && $this->mentions($text, (string) $name)) {
                        $matchedModels[] = $name;
                    }
                }

                if (!empty($matchedModels)) {
                    $query->whereHas('model', function ($q) use ($matchedModels) {
                        $q->whereIn('name', $matchedModels);
                    });
                    $hasFilter = true;
                }
            }

            // Body style, fuel type and steering are field-slug UUIDs.
            foreach (['body', 'fuel', 'steering'] as $column) {
                $ids = $this->matchingSlugIds($text, $column);
                if (!empty($ids)) {
                    $query->whereIn($column, $ids);
                    $hasFilter = true;
                }
            }

            // "Automatic" means anything that is not manual (Automatic, CVT, Dual Clutch).
            if (preg_match('/\b(manual|mt)\b/i', $text)) {
                $manualIds = $this->slugIdsForLabels('transmission', ['Manual']);
                if (!empty($manualIds)) {
                    $query->whereIn('transmission', $manualIds);
                    $hasFilter = true;
                }
            } elseif (preg_match('/\b(automatic|auto)\b/i', $text)) {
                $manualIds = $this->slugIdsForLabels('transmission', ['Manual']);
                if (!empty($manualIds)) {
                    $query->whereNotIn('transmission', $manualIds);
                }
                $hasFilter = true;
            } else {
                $ids = $this->matchingSlugIds($text, 'transmission');
                if (!empty($ids)) {
                    $query->whereIn('transmission', $ids);
                    $hasFilter = true;
                }
            }

            // Budget / price: "under $10,000", "budget 20k", "cheapest", "deals".
            $maxUsd = $this->extractMaxUsd($text);
            if ($maxUsd !== null) {
                $query->where('price', '<=', $maxUsd * getUsdExchangeRate());
                $hasFilter = true;
                $sortAsc = true;
            }

            if (preg_match('/\b(cheap(est)?|affordable|budget|deal(s)?|low(est)? price|value)\b/i', $text)) {
                $sortAsc = true;
                $hasFilter = true;
            }

            if (preg_match('/\b(most expensive|premium|luxury|high(est)? price)\b/i', $text)) {
                $sortAsc = false;
                $hasFilter = true;
            }

            // Model year, e.g. "2018" or "2020 model".
            if (preg_match('/\b(19[89]\d|20[0-2]\d)\b/', $text, $yearMatch)) {
                $year = (int) $yearMatch[1];
                if (!($maxUsd !== null && (int) $maxUsd === $year)) {
                    $query->where('manufacture_year', (string) $year);
                    $hasFilter = true;
                }
            }

            if (!$hasFilter) {
                return [];
            }

            $stocks = $query
                ->orderBy('price', $sortAsc ? 'asc' : 'desc')
                ->limit($limit)
                ->get();
            if ($stocks->isEmpty()) {
                return [];
            }

            $vehicles = [];
            foreach ($stocks as $stock) {
                $name = trim(($stock->make->name ?? '') . ' ' . ($stock->model->name ?? ''));
                if ($name === '') {
                    $name = 'Vehicle';
                }

                $vehicles[] = [
                    'id' => $stock->id,
                    'name' => $name,
                    'year' => $stock->manufacture_year ?: $stock->registration_year,
                    'price_usd' => (int) round(convertPriceToUsd($stock->price)),
                    'mileage' => $stock->mileage !== null ? (int) $stock->mileage : null,
                    // Relative path: the model echoes it back, and the widget only turns
                    // same-origin /details/<uuid> paths into links. Absolute URLs from the
                    // model are far easier to fake and wrap badly inside the chat bubble.
                    'path' => '/details/' . $stock->id,
                    'url' => $root . '/details/' . $stock->id,
                ];
            }

            return $vehicles;
        } catch (\Throwable $e) {
            report($e);

            return [];
        }
    }

    /**
     * Field-slug ids whose label appears in the text for a stock column.
     *
     * @return array<int, string>
     */
    protected function matchingSlugIds(string $text, string $column): array
    {
        $stockIds = Stock::query()
            ->whereNotNull($column)
            ->distinct()
            ->pluck($column)
            ->all();

        if (empty($stockIds)) {
            return [];
        }

        $labels = \Illuminate\Support\Facades\DB::table('field_slugs')
            ->whereIn('id', $stockIds)
            ->pluck('value', 'id');

        $ids = [];
        foreach ($labels as $id => $label) {
            if ($this->mentions($text, (string) $label)) {
                $ids[] = (string) $id;
            }
        }

        return $ids;
    }

    /**
     * @param array<int, string> $labels
     * @return array<int, string>
     */
    protected function slugIdsForLabels(string $column, array $labels): array
    {
        if (empty($labels)) {
            return [];
        }

        $stockIds = Stock::query()
            ->whereNotNull($column)
            ->distinct()
            ->pluck($column)
            ->all();

        if (empty($stockIds)) {
            return [];
        }

        return \Illuminate\Support\Facades\DB::table('field_slugs')
            ->whereIn('id', $stockIds)
            ->whereIn('value', $labels)
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();
    }

    /**
     * Pull a maximum budget in USD out of a sentence, e.g. "under $10,000",
     * "budget 20k" or "max 15,000 dollars".
     *
     * A bare number is only treated as money when it cannot be a model year, so
     * "from around 2018" stays a year filter instead of a USD 2,018 budget.
     */
    protected function extractMaxUsd(string $text): ?float
    {
        $number = '([\d][\d,]*(?:\.\d+)?)';

        // An explicit currency marker anywhere makes it money.
        $moneyPatterns = [
            '/\$\s*' . $number . '\s*(k|thousand)?/i',
            '/' . $number . '\s*(k|thousand|usd|dollars?)\b/i',
            '/\busd\s+' . $number . '/i',
        ];

        foreach ($moneyPatterns as $pattern) {
            if (!preg_match($pattern, $text, $match)) {
                continue;
            }

            $amount = (float) str_replace(',', '', $match[1]);
            $suffix = strtolower($match[2] ?? '');

            if ($suffix === 'k' || $suffix === 'thousand') {
                $amount *= 1000;
            }

            if ($amount > 0) {
                return $amount;
            }
        }

        // Budget wording with no currency marker: still a budget unless the value
        // falls in the plausible model-year range.
        $triggers = '(?:under|below|less than|up to|max(?:imum)?|budget(?: of| around| about)?|within|around|about|near|close to)';

        if (preg_match('/\b' . $triggers . '\s+' . $number . '\b/i', $text, $match)) {
            $amount = (float) str_replace(',', '', $match[1]);

            if ($amount > 0 && ($amount < 1900 || $amount > 2100)) {
                return $amount;
            }
        }

        return null;
    }

    /**
     * Case-insensitive whole-word phrase match.
     */
    protected function mentions(string $haystack, string $needle): bool
    {
        $needle = trim(mb_strtolower($needle));
        if ($needle === '') {
            return false;
        }

        return (bool) preg_match('/(?<![a-z0-9])' . preg_quote($needle, '/') . '(?![a-z0-9])/iu', $haystack);
    }

    /**
     * Snapshot of live site data so the guide can answer inventory questions
     * (e.g. "how many cars are listed?", "is Audi available?").
     *
     * @return array<string, mixed>
     */
    protected function siteSnapshot(): array
    {
        try {
            return \Illuminate\Support\Facades\Cache::remember('site_ai_snapshot_v4', now()->addMinutes(5), function () {
                // Every figure below describes publicly visible stock only, otherwise the
                // guide would advertise counts and prices a visitor cannot see.
                // Qualified: the brand/model aggregates below join `makes` and `models`, and
                // those tables also have a `status` column, which MySQL cannot resolve bare.
                $visible = fn () => Stock::query()->where('stocks.status', 1);

                $minPrice = $visible()->min('price');
                $maxPrice = $visible()->max('price');

                // Count stock per brand.
                $makes = $visible()
                    ->leftJoin('makes', 'makes.id', '=', 'stocks.make_id')
                    ->selectRaw("COALESCE(makes.name, 'Unknown') as name, COUNT(*) as total")
                    ->groupBy('makes.name')
                    ->orderByDesc('total')
                    ->pluck('total', 'name');

                // Count stock per model, grouped by brand.
                $modelRows = $visible()
                    ->leftJoin('makes', 'makes.id', '=', 'stocks.make_id')
                    ->leftJoin('models', 'models.id', '=', 'stocks.model_id')
                    ->selectRaw("COALESCE(makes.name, 'Unknown') as make, COALESCE(models.name, 'Unknown') as model, COUNT(*) as total")
                    ->groupBy('makes.name', 'models.name')
                    ->orderBy('make')
                    ->orderByDesc('total')
                    ->get();

                $models = [];
                foreach ($modelRows as $row) {
                    $models[$row->make][$row->model] = (int) $row->total;
                }

                // Body styles, fuel types and origin/destination ports are stored
                // as field_slug UUIDs, so resolve their labels.
                $slugLabels = function (string $column) use ($visible): array {
                    $counts = $visible()->selectRaw("{$column}, COUNT(*) as total")
                        ->whereNotNull($column)
                        ->where($column, '!=', '')
                        ->groupBy($column)
                        ->pluck('total', $column);

                    if ($counts->isEmpty()) {
                        return [];
                    }

                    $labels = \Illuminate\Support\Facades\DB::table('field_slugs')
                        ->whereIn('id', $counts->keys()->all())
                        ->pluck('value', 'id');

                    $resolved = [];
                    foreach ($counts as $id => $total) {
                        $label = $labels[$id] ?? 'Unknown';
                        $resolved[$label] = ($resolved[$label] ?? 0) + (int) $total;
                    }
                    arsort($resolved);

                    return $resolved;
                };

                $transmissions = $slugLabels('transmission');
                $steerings = $slugLabels('steering');

                $priceBands = [
                    'Under USD 10,000' => 0,
                    'USD 10,000 - 20,000' => 0,
                    'USD 20,000 - 30,000' => 0,
                    'USD 30,000 - 50,000' => 0,
                    'USD 50,000+' => 0,
                ];
                foreach ($visible()->pluck('price') as $price) {
                    $usd = convertPriceToUsd((float) $price);
                    if ($usd < 10000) {
                        $priceBands['Under USD 10,000']++;
                    } elseif ($usd < 20000) {
                        $priceBands['USD 10,000 - 20,000']++;
                    } elseif ($usd < 30000) {
                        $priceBands['USD 20,000 - 30,000']++;
                    } elseif ($usd < 50000) {
                        $priceBands['USD 30,000 - 50,000']++;
                    } else {
                        $priceBands['USD 50,000+']++;
                    }
                }

                // manufacture_year is a varchar: compare it numerically and ignore
                // anything that is not a four-digit year.
                $yearRange = $visible()
                    ->where('manufacture_year', 'regexp', '^(19|20)[0-9]{2}$')
                    ->selectRaw('MIN(CAST(manufacture_year AS UNSIGNED)) as year_min, MAX(CAST(manufacture_year AS UNSIGNED)) as year_max')
                    ->first();

                return [
                    'vehicles' => $visible()->count(),
                    'makes' => $makes->toArray(),
                    'models' => $models,
                    'bodies' => $slugLabels('body'),
                    'fuels' => $slugLabels('fuel'),
                    'transmissions' => $transmissions,
                    'automatic_total' => array_sum($transmissions) - (int) ($transmissions['Manual'] ?? 0),
                    'steerings' => $steerings,
                    'countries' => $slugLabels('country'),
                    'price_bands' => array_filter($priceBands),
                    'year_min' => ($yearRange && $yearRange->year_min) ? (int) $yearRange->year_min : null,
                    'year_max' => ($yearRange && $yearRange->year_max) ? (int) $yearRange->year_max : null,
                    'min_usd' => $minPrice ? (int) round(convertPriceToUsd($minPrice)) : null,
                    'max_usd' => $maxPrice ? (int) round(convertPriceToUsd($maxPrice)) : null,
                ];
            });
        } catch (\Throwable $e) {
            report($e);

            // Never let a stats lookup break the chat.
            return [];
        }
    }

    /**
     * Resolve config-based import rates for destinations mentioned in the
     * message so the guide quotes real site figures instead of guessing.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function destinationRates(string $message): array
    {
        try {
            $text = mb_strtolower($message);
            $ports = (array) config('ports', []);
            $found = [];

            foreach ($ports as $country => $countryPorts) {
                $countryPorts = (array) $countryPorts;
                $matchedPort = null;

                foreach ($countryPorts as $port) {
                    $port = (string) $port;
                    $basePort = trim((string) preg_replace('/\s*\([^)]*\)\s*/', ' ', $port));

                    // Skip a port that belongs to a different country, e.g. Niger's
                    // list includes "Lagos (Nigeria)".
                    if (preg_match('/\(([^)]+)\)/', $port, $paren)) {
                        $portCountry = null;
                        foreach (array_keys($ports) as $candidate) {
                            if ($this->mentions(mb_strtolower($paren[1]), (string) $candidate)) {
                                $portCountry = $candidate;
                                break;
                            }
                        }
                        if ($portCountry !== null && $portCountry !== $country) {
                            continue;
                        }
                    }

                    if ($this->mentions($text, $port) || ($basePort !== '' && $this->mentions($text, $basePort))) {
                        $matchedPort = $port;
                        break;
                    }
                }

                if ($matchedPort !== null || $this->mentions($text, (string) $country)) {
                    $found[$country] = $matchedPort ?: ($countryPorts[0] ?? '');
                    if (count($found) >= 3) {
                        break;
                    }
                }
            }

            $rates = [];
            foreach ($found as $country => $port) {
                $rate = $this->ai->staticRates($country, (string) $port);
                $rates[] = [
                    'country' => $country,
                    'port' => (string) $port,
                    'customs_duty_rate' => (float) ($rate['customs_duty_rate'] ?? 0),
                    'tax_rate' => (float) ($rate['tax_rate'] ?? 0),
                    'insurance_rate' => (float) ($rate['insurance_rate'] ?? 0),
                    'freight' => (float) ($rate['freight'] ?? 0),
                    'port_handling' => (float) ($rate['port_handling'] ?? 0),
                ];
            }

            return $rates;
        } catch (\Throwable $e) {
            report($e);

            return [];
        }
    }
}
