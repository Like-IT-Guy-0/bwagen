<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Stock;

class OpenRouterService
{
    protected string $apiKey;
    protected string $baseUrl;
    protected string $model;
    protected float $temperature;
    protected string $referer;
    protected string $title;

    public function __construct()
    {
        $this->apiKey = (string) config('openrouter.api_key', '');
        $this->baseUrl = (string) config('openrouter.base_url', 'https://openrouter.ai/api/v1');
        $this->model = (string) config('openrouter.model', 'openrouter/free');
        $this->temperature = (float) config('openrouter.temperature', 0.3);
        $this->referer = (string) config('openrouter.http_referer', 'https://bwagen.com');
        $this->title = (string) config('openrouter.title', 'Bwagen Vehicle AI');
    }

    /**
     * All configured providers in priority order (primary first, then fallbacks).
     *
     * @return array<int, array{name: string, base_url: string, api_key: string, model: string}>
     */
    public function providers(): array
    {
        $providers = [];

        if (filled($this->apiKey)) {
            $providers[] = [
                'name' => $this->providerName($this->baseUrl),
                'base_url' => $this->baseUrl,
                'api_key' => $this->apiKey,
                'model' => $this->model,
            ];
        }

        foreach ((array) config('openrouter.fallbacks', []) as $fallback) {
            if (blank($fallback['api_key'] ?? null) || blank($fallback['base_url'] ?? null) || blank($fallback['model'] ?? null)) {
                continue;
            }

            // Avoid retrying an identical endpoint/model (e.g. same provider set twice).
            $duplicate = false;
            foreach ($providers as $existing) {
                if (rtrim($existing['base_url'], '/') === rtrim($fallback['base_url'], '/')
                    && $existing['model'] === $fallback['model']) {
                    $duplicate = true;
                    break;
                }
            }
            if ($duplicate) {
                continue;
            }

            $providers[] = [
                'name' => (string) ($fallback['name'] ?? $this->providerName($fallback['base_url'])),
                'base_url' => (string) $fallback['base_url'],
                'api_key' => (string) $fallback['api_key'],
                'model' => (string) $fallback['model'],
            ];
        }

        return $providers;
    }

    /**
     * Whether at least one AI provider (primary or fallback) is configured.
     */
    public function isConfigured(): bool
    {
        return $this->providers() !== [];
    }

    /**
     * Generic chat completion. Tries the primary provider, then any fallbacks
     * (e.g. Groq) when a provider is rate-limited or unavailable.
     *
     * @throws \RuntimeException When no provider is configured or every provider fails.
     */
    public function chat(array $messages, ?float $temperature = null, ?int $maxTokens = null): string
    {
        $providers = $this->providers();
        if ($providers === []) {
            throw new \RuntimeException('No AI provider is configured. Set OPENROUTER_API_KEY (or a fallback provider key) in .env.');
        }

        $temperature = $temperature ?? $this->temperature;
        $lastError = null;

        // Skip providers that recently failed (e.g. daily/monthly limit). If every
        // provider is marked down, still try them in case a limit has reset.
        $active = array_values(array_filter(
            $providers,
            fn (array $provider): bool => !\Illuminate\Support\Facades\Cache::has($this->downKey($provider))
        ));
        if ($active === []) {
            $active = $providers;
        }

        foreach ($active as $provider) {
            try {
                return $this->requestChat($provider, $messages, $temperature, $maxTokens);
            } catch (\Throwable $e) {
                $lastError = $e;
                Log::warning('AI provider failed; trying next provider if available.', [
                    'provider' => $provider['name'],
                    'model' => $provider['model'],
                    'status' => $e->getCode(),
                    'message' => $e->getMessage(),
                ]);
            }
        }

        throw $lastError instanceof \Throwable
            ? $lastError
            : new \RuntimeException('All AI providers failed.');
    }

    /**
     * Perform a single chat completion against one provider.
     *
     * @param array{name: string, base_url: string, api_key: string, model: string} $provider
     *
     * @throws \RuntimeException
     */
    protected function requestChat(array $provider, array $messages, float $temperature, ?int $maxTokens): string
    {
        $url = rtrim($provider['base_url'], '/') . '/chat/completions';
        $payload = [
            'model' => $provider['model'],
            'messages' => $messages,
            'temperature' => $temperature,
        ];
        if ($maxTokens) {
            $payload['max_tokens'] = $maxTokens;
        }

        $headers = [
            'Authorization' => 'Bearer ' . $provider['api_key'],
            'Content-Type' => 'application/json',
        ];
        // Attribution headers are OpenRouter-specific; skip them for other hosts.
        if (str_contains($provider['base_url'], 'openrouter.ai')) {
            $headers['HTTP-Referer'] = $this->referer;
            $headers['X-Title'] = $this->title;
        }

        try {
            $res = Http::timeout(30)->withHeaders($headers)->post($url, $payload);

            if ($res->successful()) {
                $data = $res->json();
                $content = $data['choices'][0]['message']['content'] ?? null;
                if (is_string($content) && trim($content) !== '') {
                    \Illuminate\Support\Facades\Cache::forget($this->downKey($provider));
                    return trim($content);
                }
                \Illuminate\Support\Facades\Cache::put($this->downKey($provider), true, now()->addMinutes(2));
                Log::warning('AI provider returned empty or unexpected payload.', [
                    'provider' => $provider['name'],
                    'body' => mb_substr((string) $res->body(), 0, 500),
                ]);
                throw new \RuntimeException('AI provider returned an unexpected response.');
            }

            \Illuminate\Support\Facades\Cache::put(
                $this->downKey($provider),
                true,
                now()->addMinutes($res->status() === 429 ? 5 : 2)
            );
            Log::warning('AI provider HTTP error.', [
                'provider' => $provider['name'],
                'status' => $res->status(),
                'body' => mb_substr((string) $res->body(), 0, 500),
            ]);
            if ($res->status() === 429) {
                throw new \RuntimeException('AI provider rate limit reached (HTTP 429).', 429);
            }
            throw new \RuntimeException('AI request failed (HTTP ' . $res->status() . ').', $res->status());
        } catch (\RuntimeException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('AI provider exception (' . $provider['name'] . '): ' . $e->getMessage());
            throw new \RuntimeException('Unable to reach the AI provider.');
        }
    }

    /**
     * Cache key used to temporarily skip a provider that is known to be down.
     */
    protected function downKey(array $provider): string
    {
        return 'ai_provider_down_' . md5(rtrim((string) $provider['base_url'], '/') . '|' . $provider['model']);
    }

    /**
     * Human-readable provider label derived from its base URL.
     */
    protected function providerName(string $baseUrl): string
    {
        $host = parse_url($baseUrl, PHP_URL_HOST) ?: $baseUrl;

        return match (true) {
            str_contains($host, 'openrouter.ai') => 'openrouter',
            str_contains($host, 'groq.com') => 'groq',
            str_contains($host, 'mistral.ai') => 'mistral',
            str_contains($host, 'cerebras.ai') => 'cerebras',
            str_contains($host, 'nvidia.com') => 'nvidia',
            default => $host,
        };
    }

    /**
     * Answer a question about a specific vehicle (details route).
     */
    public function vehicleChat(Stock $stock, string $question, array $history = []): string
    {
        $specs = $this->buildVehicleContext($stock);

        $system = "You are an AI vehicle advisor for Bwagen, a vehicle import marketplace.\n"
            . "You are answering questions about ONE specific vehicle listed below. Use only the provided vehicle details and general automotive/import knowledge. Be helpful, concise, and professional.\n"
            . "If asked about pricing, import costs, shipping, or recommendations, give practical guidance and note that final costs depend on destination regulations.\n"
            . "If the user asks something completely unrelated to vehicles (weather, cooking, sports, etc.), politely say you can only help with vehicle-related questions.\n\n"
            . "VEHICLE DETAILS:\n" . $specs;

        $messages = [['role' => 'system', 'content' => $system]];
        $recentHistory = array_slice($history, -20);
        foreach ($recentHistory as $h) {
            $role = $h['role'] ?? null;
            $content = $h['content'] ?? null;
            if (in_array($role, ['user', 'assistant'], true) && is_string($content) && trim($content) !== '') {
                $messages[] = ['role' => $role, 'content' => mb_substr(trim($content), 0, 2000)];
            }
        }
        $messages[] = ['role' => 'user', 'content' => trim($question)];

        return $this->chat($messages, null, 800);
    }

    /**
     * Get realistic import-cost rates for a destination country/port/vehicle.
     * Returns an array of rates, or null on failure (caller falls back to fixed rates).
     *
     * @return array|null
     */
    public function estimateRates(float $vehiclePrice, string $country, string $port, string $make = '', string $model = '', int $year = 0, string $fuelType = '', string $transmission = '', string $origin = ''): ?array
    {
        if (!$this->isConfigured()) {
            return null;
        }

        $baseline = $this->staticRates($country, $port);

        // Cache by destination + vehicle attributes + price bucket to keep AI calls fast.
        $cacheKey = 'import_rates_' . md5(implode('|', [
            $country,
            $port,
            $origin,
            $make,
            $model,
            $year,
            $fuelType,
            $transmission,
            round($vehiclePrice / 1000),
        ]));
        $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        $dutyPct = round($baseline['customs_duty_rate'] * 100, 1);
        $taxPct = round($baseline['tax_rate'] * 100, 1);
        $insPct = round($baseline['insurance_rate'] * 100, 2);
        $handlingUsd = number_format($baseline['port_handling'], 0);
        $freightUsd = number_format($baseline['freight'], 0);
        $originLine = $origin !== '' ? $origin : 'an unspecified origin (assume a major Asian export hub)';

        $prompt = "You are a vehicle import cost advisor with real-world freight and customs knowledge. Provide realistic, destination-specific import cost rates.\n"
            . "Vehicle: " . ($make ?: 'vehicle') . " " . ($model ?: '') . " (year: " . ($year ?: 'unknown') . ", price USD: " . number_format($vehiclePrice, 2) . ", fuel: " . ($fuelType ?: 'unknown') . ", transmission: " . ($transmission ?: 'unknown') . ").\n"
            . "Origin (port of loading): " . $originLine . ".\n"
            . "Destination: " . ($country ?: 'unknown') . ", port: " . ($port ?: 'unknown') . ".\n\n"
            . "Authoritative real-world reference figures for this destination (anchor your answer to these):\n"
            . "- customs duty: {$dutyPct}% of vehicle value\n"
            . "- import tax / VAT / GST: {$taxPct}%\n"
            . "- marine insurance: {$insPct}% of vehicle value\n"
            . "- typical port handling at this port: about \${$handlingUsd}\n"
            . "- typical ocean freight for this route: about \${$freightUsd}\n\n"
            . "Rules:\n"
            . "- freight MUST reflect the actual ocean route from origin to the named destination port. Short regional routes are cheaper than long intercontinental routes.\n"
            . "- Do NOT reuse the same freight number for different destinations or ports; each must be route-specific.\n"
            . "- customs_duty_rate and tax_rate must reflect THIS country's real vehicle import rules. Stay within about 10 percentage points of the reference unless the country has a well-known different rate.\n"
            . "- All monetary values MUST be in USD (not local currency).\n"
            . "Return ONLY valid JSON (no markdown) with these keys:\n"
            . "- freight: number (USD, typical ocean freight for this specific route)\n"
            . "- insurance_rate: number (decimal, e.g. 0.015 for 1.5% of vehicle price)\n"
            . "- customs_duty_rate: number (decimal, e.g. 0.25 for 25%)\n"
            . "- port_handling: number (USD, terminal/port charges at this port)\n"
            . "- tax_rate: number (decimal, e.g. 0.15 for 15%)\n"
            . "- reason: string (1-2 sentences explaining why these numbers fit this route and destination)\n"
            . "- tips: array of 2-3 short practical tips\n"
            . "Use real-world values. Do not use generic placeholders.";

        try {
            $resp = $this->chat([['role' => 'user', 'content' => $prompt]], 0.2, 400);
            $json = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($resp));
            $data = json_decode($json, true);

            $requiredNumeric = ['freight', 'insurance_rate', 'customs_duty_rate', 'port_handling', 'tax_rate'];
            if (!is_array($data)) {
                return null;
            }
            foreach ($requiredNumeric as $key) {
                if (!isset($data[$key]) || !is_numeric($data[$key]) || (float) $data[$key] < 0) {
                    return null;
                }
            }

            $normalizeRate = function ($val, float $max): float {
                $f = (float) $val;
                // Guard against models returning percentages (e.g. 15 instead of 0.15)
                if ($f > $max && $f <= 200) {
                    $f = $f / 100;
                }
                return max(0.0, min($max, $f));
            };

            // Keep AI numbers honest: money values may only move within a realistic
            // band around the real-world baseline. This prevents a model from
            // returning one generic freight for every destination.
            $clampAround = function (float $value, float $reference, float $spread): float {
                if ($reference <= 0) {
                    return max(0.0, $value);
                }
                return max($reference * (1 - $spread), min($reference * (1 + $spread), $value));
            };

            $rates = [
                'freight' => round($clampAround((float) $data['freight'], (float) $baseline['freight'], 0.30), 2),
                'insurance_rate' => $normalizeRate($data['insurance_rate'], 0.25),
                'customs_duty_rate' => $normalizeRate($data['customs_duty_rate'], 2.5),
                'port_handling' => round($clampAround((float) $data['port_handling'], (float) $baseline['port_handling'], 0.40), 2),
                'tax_rate' => $normalizeRate($data['tax_rate'], 1.5),
                'reason' => is_string($data['reason'] ?? null) ? trim($data['reason']) : '',
                'tips' => is_array($data['tips'] ?? null)
                    ? array_values(array_filter($data['tips'], 'is_string'))
                    : [],
                'source' => 'ai',
            ];
            \Illuminate\Support\Facades\Cache::put($cacheKey, $rates, now()->addHours(12));
            return $rates;
        } catch (\Throwable $e) {
            Log::warning('AI estimateRates failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Resolve realistic rates from the offline import_rates config.
     * Returns the same shape as estimateRates().
     */
    public function staticRates(string $country, string $port): array
    {
        $config = config('import_rates', []);
        $default = $config['default'] ?? [
            'freight' => 900, 'insurance_rate' => 0.015, 'customs_duty_rate' => 0.20,
            'port_handling' => 250, 'tax_rate' => 0.18,
        ];
        $overrides = $config['overrides'] ?? [];
        $regions = $config['regions'] ?? [];
        $countryRegion = $config['country_region'] ?? [];

        if (isset($overrides[$country])) {
            $r = $overrides[$country];
        } else {
            $region = $countryRegion[$country] ?? null;
            $r = ($region && isset($regions[$region])) ? $regions[$region] : $default;
        }

        // Port-specific variation: terminal handling and freight differ slightly
        // between ports even within the same country. Deterministic per port name
        // so the same port always returns the same estimate.
        $seed = crc32(mb_strtolower(trim($port)));
        $handlingFactor = 1 + ((($seed % 21) - 10) / 100); // 0.90 .. 1.10
        $freightFactor = 1 + ((($seed % 11) - 5) / 100);   // 0.95 .. 1.05

        $portHandling = round((float) $r['port_handling'] * $handlingFactor, 2);
        $freight = round((float) $r['freight'] * $freightFactor, 2);

        return [
            'freight' => $freight,
            'insurance_rate' => (float) $r['insurance_rate'],
            'customs_duty_rate' => (float) $r['customs_duty_rate'],
            'port_handling' => $portHandling,
            'tax_rate' => (float) $r['tax_rate'],
            'reason' => 'Rates based on real-world ' . $country . ' import duty, tax, freight and port handling averages.',
            'tips' => [
                'Verify current duty rates with local customs before importing.',
                'Use a licensed customs broker for accurate assessment.',
                'Marine insurance is recommended for the full transit period.',
            ],
            'source' => 'static',
        ];
    }

    protected function buildVehicleContext(Stock $stock): string
    {
        $stock->loadMissing([
            'make', 'model', 'package', 'fcountry', 'fcolor',
            'ffuel', 'fsteering', 'ftransmission', 'fdrive', 'fstock_action',
        ]);

        $lines = [];
        $lines[] = 'Ref. No.: ' . strtoupper(substr((string) $stock->id, 0, 6));
        $lines[] = 'Make: ' . ($stock->make->name ?? 'N/A');
        $lines[] = 'Model: ' . ($stock->model->name ?? 'N/A');
        $lines[] = 'Package: ' . ($stock->package->name ?? 'N/A');
        $lines[] = 'Manufacture: ' . trim(($stock->manufacture_year ?? 'N/A') . ($stock->manufacture_month ? '/' . $stock->manufacture_month : ''));
        $lines[] = 'Registration: ' . trim(($stock->registration_year ?? 'N/A') . ($stock->registration_month ? '/' . $stock->registration_month : ''));
        $baseCurrency = strtoupper((string) config('global.amount_currency', 'USD'));
        $usdPrice = convertPriceToUsd((float) $stock->price);
        $priceLine = 'Price (FOB): USD ' . number_format($usdPrice, 2);
        if ($baseCurrency !== 'USD') {
            $priceLine .= ' (listed: ' . $baseCurrency . ' ' . number_format((float) $stock->price, 2)
                . ', rate: 1 USD = ' . number_format(getUsdExchangeRate(), 2) . ' ' . $baseCurrency . ')';
        }
        $lines[] = $priceLine;
        $lines[] = 'Mileage: ' . ($stock->mileage !== null ? number_format((int) $stock->mileage) . ' km' : 'N/A');
        $lines[] = 'Fuel: ' . ($stock->ffuel->value ?? 'N/A');
        $lines[] = 'Transmission: ' . ($stock->ftransmission->value ?? 'N/A');
        $lines[] = 'Steering: ' . ($stock->fsteering->value ?? 'N/A');
        $lines[] = 'Drive: ' . ($stock->fdrive->value ?? 'N/A');
        $lines[] = 'Color: ' . ($stock->fcolor->value ?? 'N/A');
        $lines[] = 'Location / Origin: ' . ($stock->fcountry->value ?? 'N/A');
        $lines[] = 'Status: ' . ($stock->fstock_action->value ?? 'N/A');
        $lines[] = 'Engine size: ' . (filled($stock->engine_stock) ? $stock->engine_stock . ' cc' : 'N/A');
        $lines[] = 'Chassis no: ' . ($stock->chassis_number ?? 'N/A');
        $lines[] = 'Seats / Doors: ' . ($stock->seats ?? 'N/A') . ' / ' . ($stock->doors ?? 'N/A');
        $lines[] = 'Weight: ' . ($stock->weight ? number_format((float) $stock->weight) . ' kg' : 'N/A');

        if (!empty($stock->standard_features)) {
            $features = is_array($stock->standard_features)
                ? $stock->standard_features
                : json_decode((string) $stock->standard_features, true);

            if (is_array($features)) {
                $featureMap = config('global.features', []);
                $on = [];
                foreach ($features as $k => $v) {
                    $key = is_int($k) ? (is_string($v) ? $v : null) : ($v ? $k : null);
                    if ($key !== null && $key !== '') {
                        $on[] = $featureMap[$key] ?? ucwords(str_replace('_', ' ', $key));
                    }
                }
                if ($on) {
                    $lines[] = 'Features: ' . implode(', ', $on);
                }
            }
        }

        return implode("\n", $lines);
    }
}