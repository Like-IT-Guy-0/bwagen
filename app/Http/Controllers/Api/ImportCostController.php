<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\EnhancedGeminiAIService;
use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\Make;
use App\Models\VModel;
use App\Models\Package;

class ImportCostController extends Controller
{
    protected $enhancedGemini;

    public function __construct()
    {
        $this->enhancedGemini = new EnhancedGeminiAIService();
    }

    /**
     * Estimate import cost for a vehicle.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function estimate(Request $request)
    {
        $validator = validator()->make($request->all(), [
            'vehicle_price' => 'required|numeric|min:0|max:5000000',
            'destination_country' => 'required|string|max:100',
            'destination_port' => 'required|string|max:100',
            'make_id' => 'nullable|exists:makes,id',
            'model_id' => 'nullable|exists:models,id',
            'year' => 'nullable|integer|min:1900|max:2035',
            'fuel_type' => 'nullable|string|max:50',
            'transmission' => 'nullable|string|max:50',
            'origin_country' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $vehiclePrice = (float) $request->input('vehicle_price');
        $makeId = $request->input('make_id');
        $modelId = $request->input('model_id');
        $year = $request->input('year');
        $fuelType = $request->input('fuel_type');
        $transmission = $request->input('transmission');

        // Country and port both reach the AI prompt and its cache key, so they must be
        // values the site actually lists. Unknown countries are rejected; ports keep
        // working when the AI destination suggester offered one outside config.
        $destination = $this->resolveDestination(
            (string) $request->input('destination_country'),
            (string) $request->input('destination_port')
        );

        if ($destination === null) {
            return response()->json([
                'success' => false,
                'message' => 'Please choose a supported destination country and port.',
            ], 422);
        }

        $destinationCountry = $destination['country'];
        $destinationPort = $destination['port'];
        $originCountry = $this->sanitizeText((string) $request->input('origin_country', ''), 60);

        // Get vehicle specs if make/model provided
        $makeName = '';
        $modelName = '';

        if ($makeId) {
            $make = Make::find($makeId);
            if ($make) {
                $makeName = $make->name;
            }
        }

        if ($modelId) {
            $model = VModel::find($modelId);
            if ($model) {
                $modelName = $model->name;
            }
        }

        // Try AI-powered realistic rates first (real-world, destination-specific).
        $ai = new \App\Services\OpenRouterService();
        $rates = $ai->estimateRates(
            (float) $vehiclePrice,
            $destinationCountry,
            $destinationPort,
            $makeName,
            $modelName,
            (int) ($year ?: 0),
            (string) ($fuelType ?: ''),
            (string) ($transmission ?: ''),
            $originCountry
        );

        $vehicleInfo = [
            'make' => $makeName,
            'model' => $modelName,
            'year' => (int) ($year ?: 0),
            'fuel_type' => (string) ($fuelType ?: ''),
            'transmission' => (string) ($transmission ?: ''),
        ];

        if (is_array($rates)) {
            $costEstimate = $this->buildEstimate(
                $rates,
                $vehiclePrice,
                $vehicleInfo,
                'Indicative estimate using AI-suggested, destination-specific rates. Actual customs assessments may vary.',
                'ai'
            );
        } else {
            // Fallback to realistic, destination-specific static rates (no AI).
            $rates = $ai->staticRates($destinationCountry, $destinationPort);
            $costEstimate = $this->buildEstimate(
                $rates,
                $vehiclePrice,
                $vehicleInfo,
                'Indicative estimate using destination-specific average rates. Actual customs assessments may vary.',
                (string) ($rates['source'] ?? 'static')
            );
        }

        return response()->json([
            'success' => true,
            'data' => $costEstimate,
        ]);
    }

    /**
     * Get vehicle recommendations based on buyer preferences.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function recommend(Request $request)
    {
        $validator = validator()->make($request->all(), [
            'budget' => 'required|numeric|min:0',
            'make' => 'sometimes|string',
            'model' => 'sometimes|string',
            'year' => 'sometimes|integer|min:1900|max:2030',
            'fuel_type' => 'sometimes|string',
            'transmission' => 'sometimes|string',
            'destination_country' => 'sometimes|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $budget = $request->input('budget');
        $make = $request->input('make');
        $model = $request->input('model');
        $year = $request->input('year');
        $fuelType = $request->input('fuel_type');
        $transmission = $request->input('transmission');
        $destinationCountry = $request->input('destination_country');

        // Get vehicles from database. Fuel, transmission and country are field-slug
        // UUIDs, so their relations must be loaded to compare readable values.
        $vehicles = Stock::with(['make', 'model', 'fcountry', 'ffuel', 'ftransmission'])
            ->where('status', 1)
            ->get();

        $recommendations = [];
        $maxScore = 150;
        $budget = (float) $budget;

        foreach ($vehicles as $stock) {
            $score = 0;
            $reasons = [];

            // Budget is provided in USD; stock prices are stored in the base currency.
            $stockPriceUsd = convertPriceToUsd($stock->price);

            // Budget check
            if ($stockPriceUsd <= $budget) {
                $score += 30;
                $reasons[] = 'Within your budget';
            } else {
                $score -= 20;
                $reasons[] = 'Exceeds your budget';
            }

            // Make match
            if ($make && $stock->make && strtolower($stock->make->name) === strtolower($make)) {
                $score += 25;
                $reasons[] = "Matches your preferred make: {$stock->make->name}";
            }

            // Model match
            if ($model && $stock->model && strtolower($stock->model->name) === strtolower($model)) {
                $score += 25;
                $reasons[] = "Matches your preferred model: {$stock->model->name}";
            }

            // Year proximity
            if ($year > 0 && $stock->manufacture_year) {
                $yearDiff = abs($stock->manufacture_year - $year);
                if ($yearDiff <= 2) {
                    $score += 15;
                    $reasons[] = "Recent model ({$stock->manufacture_year})";
                } elseif ($yearDiff <= 5) {
                    $score += 8;
                    $reasons[] = "Older model ({$stock->manufacture_year})";
                }
            }

            // Fuel type match (raw column is a field-slug UUID; compare the label).
            $stockFuel = (string) ($stock->ffuel->value ?? '');
            if ($fuelType && $stockFuel !== '' && strtolower($stockFuel) === strtolower((string) $fuelType)) {
                $score += 15;
                $reasons[] = "{$stockFuel} fuel type";
            }

            // Transmission match (label, not the stored UUID).
            $stockTransmission = (string) ($stock->ftransmission->value ?? '');
            if ($transmission && $stockTransmission !== '' && strtolower($stockTransmission) === strtolower((string) $transmission)) {
                $score += 15;
                $reasons[] = "{$stockTransmission} transmission";
            }

            // Destination country (label, not the stored UUID).
            $stockCountry = (string) ($stock->fcountry->value ?? '');
            if ($destinationCountry && $stockCountry !== '' && strtolower($stockCountry) === strtolower((string) $destinationCountry)) {
                $score += 20;
                $reasons[] = "Available in {$stockCountry}";
            }

            if ($score > 0) {
                $recommendations[] = [
                    'stock' => $stock,
                    'score' => $score,
                    'max_score' => $maxScore,
                    'reasons' => $reasons,
                    'vehicle' => [
                        'make' => $stock->make->name ?? 'Unknown',
                        'model' => $stock->model->name ?? 'Unknown',
                        'year' => $stock->manufacture_year,
                        'price' => round($stockPriceUsd, 2),
                        'title_image' => $stock->title_image,
                        'fuel' => $stockFuel,
                        'transmission' => $stockTransmission,
                        'country' => $stockCountry,
                    ],
                ];
            }
        }

        // Sort by score descending
        usort($recommendations, fn($a, $b) => $b['score'] <=> $a['score']);

        // Return top 5 recommendations
        $topRecommendations = array_slice($recommendations, 0, 5);

        // Slim down the payload: keep the identifiers the frontend needs plus the
        // relation labels the comparison report renders, so no raw UUIDs leak out.
        foreach ($topRecommendations as &$rec) {
            $stock = $rec['stock'];
            $rec['stock'] = [
                'id' => $stock->id ?? null,
                'title_image' => $stock->title_image ?? null,
                'ffuel' => ['value' => $stock->ffuel->value ?? null],
                'ftransmission' => ['value' => $stock->ftransmission->value ?? null],
            ];
        }
        unset($rec);

        // Generate comparison report
        $comparisonReport = $this->enhancedGemini->generateComparisonReport(
            $topRecommendations,
            $budget,
            (string) ($destinationCountry ?: '')
        );

        return response()->json([
            'success' => true,
            'data' => [
                'recommendations' => $topRecommendations,
                'count' => count($topRecommendations),
                'comparison_report' => $comparisonReport,
            ],
        ]);
    }

    /**
     * Validate and suggest destination country/port.
     * Uses AI to suggest valid destinations and correct invalid inputs.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function suggestDestination(Request $request)
    {
        $validator = validator()->make($request->all(), [
            'country' => 'sometimes|nullable|string|max:100',
            'port' => 'sometimes|nullable|string|max:100',
            'vehicle_price' => 'sometimes|numeric|min:0',
            'vehicle_make' => 'sometimes|nullable|string|max:100',
            'vehicle_model' => 'sometimes|nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Everything below is echoed into an AI prompt and hashed into a cache key, so
        // bound and clean it first: control characters and unbounded text are both risks.
        $country = $this->sanitizeText((string) $request->input('country', ''), 60);
        $port = $this->sanitizeText((string) $request->input('port', ''), 50);
        $price = is_numeric($request->input('vehicle_price')) ? (float) $request->input('vehicle_price') : null;
        $make = $this->sanitizeText((string) $request->input('vehicle_make', ''), 40);
        $model = $this->sanitizeText((string) $request->input('vehicle_model', ''), 40);

        $countries = config('global.countries', []);

        // Check if country is valid
        $countryValid = empty($country) || in_array($country, $countries);
        $suggestedCountry = $country;
        $suggestedPort = $port;

        // If country is invalid, find closest match
        if (!$countryValid && !empty($country)) {
            $closest = '';
            $shortest = -1;
            foreach ($countries as $c) {
                $lev = levenshtein(strtolower($country), strtolower($c));
                if ($shortest < 0 || $lev < $shortest) {
                    $closest = $c;
                    $shortest = $lev;
                }
            }
            $suggestedCountry = $closest;
        }

        // Comprehensive port map (offline, covers every country).
        $portSuggestions = config('ports', []);

        // If port is empty or invalid, suggest based on country
        if (empty($port) || !empty($country)) {
            $targetCountry = $countryValid ? $country : $suggestedCountry;
            if (isset($portSuggestions[$targetCountry])) {
                $suggestedPort = $portSuggestions[$targetCountry][0];
            }
        }

        // Cache: return instantly if we've already computed this suggestion. The key is
        // normalised (case and whitespace variants must not each cost an AI call) and the
        // price is bucketed, so the file cache cannot grow per arbitrary input.
        $cacheKey = 'suggest_dest_v2_' . md5(implode('|', [
            mb_strtolower($country),
            mb_strtolower($port),
            mb_strtolower($make),
            mb_strtolower($model),
            $price === null ? '' : (string) (int) (floor($price / 5000) * 5000),
        ]));
        $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
        if (is_array($cached)) {
            return response()->json(['success' => true, 'data' => $cached]);
        }

        // Port suggestions still work without AI. Only call the provider when a
        // configured key is present; provider error text must never reach buyers.
        $aiSuggestion = null;
        $aiAvailable = (new \App\Services\OpenRouterService())->isConfigured();
        $aiSucceeded = !$aiAvailable;
        if ($aiAvailable) {
            try {
                $prompt = "You are a vehicle import advisor for Bwagen. ";
                $prompt .= "The user wants to import a " . ($make ?: 'vehicle') . " " . ($model ?: '') . " (price: " . ($price ?: 'unknown') . "). ";
                $prompt .= "They entered country: '" . ($country ?: 'not specified') . "' and port: '" . ($port ?: 'not specified') . "'. ";
                if (!$countryValid) {
                    $prompt .= "The country appears invalid or misspelled. ";
                }
                if (empty($port)) {
                    $prompt .= "No port was specified. ";
                }
                $prompt .= "Provide a detailed suggestion including: ";
                $prompt .= "1. Best destination country and port for this vehicle. ";
                $prompt .= "2. Why this destination is recommended (shipping routes, port capacity, import regulations). ";
                $prompt .= "3. Estimated additional costs (freight, insurance, duty, taxes) as percentages. ";
                $prompt .= "4. Alternative ports in the same region. ";
                $prompt .= "5. Important tips for importing to this destination. ";
                $prompt .= "Respond in JSON with keys: suggested_country, suggested_port, reason, estimated_costs (object with freight_pct, insurance_pct, duty_pct, tax_pct), alternative_ports (array), and additional_tips. Return ONLY valid JSON, no markdown.";

                $ai = new \App\Services\OpenRouterService();
                $aiResponse = $ai->chat([['role' => 'user', 'content' => $prompt]], null, 800);

                // OpenRouter may return a fenced JSON block. Decode the complete object.
                $json = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($aiResponse));
                $decoded = json_decode($json, true);
                if (is_array($decoded)) {
                    $aiSuggestion = $decoded;
                    $aiSucceeded = true;

                    if (!empty($aiSuggestion['suggested_port']) && is_string($aiSuggestion['suggested_port'])) {
                        $suggestedPort = $aiSuggestion['suggested_port'];
                        // Keep the user's selected country; do not let the AI override the destination.
                    }

                    $aiPorts = array_filter(array_merge(
                        [is_string($aiSuggestion['suggested_port'] ?? null) ? $aiSuggestion['suggested_port'] : null],
                        is_array($aiSuggestion['alternative_ports'] ?? null) ? $aiSuggestion['alternative_ports'] : []
                    ), 'is_string');
                    if ($aiPorts) {
                        $knownPorts = $portSuggestions[$suggestedCountry] ?? [];
                        $portSuggestions[$suggestedCountry] = array_values(array_unique(array_merge($knownPorts, $aiPorts)));
                    }
                }
                if (empty($portSuggestions[$suggestedCountry])) {
                    $portSuggestions[$suggestedCountry] = [];
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $responseData = [
            'country_valid' => $countryValid,
            'suggested_country' => $suggestedCountry,
            'suggested_port' => $suggestedPort,
            'port_suggestions' => isset($portSuggestions[$suggestedCountry]) ? $portSuggestions[$suggestedCountry] : [],
            'ai_suggestion' => $aiSuggestion,
            'ai_available' => $aiAvailable,
            'message' => $countryValid
                ? 'Country is valid. Suggested port: ' . $suggestedPort
                : "Country '{$country}' not found. Did you mean '{$suggestedCountry}'?",
        ];

        // Only cache when AI succeeded (or is intentionally disabled) so transient outages aren't
        // cached, and keep the TTL short: every entry is disk on the file cache driver.
        if ($aiSucceeded) {
            \Illuminate\Support\Facades\Cache::put($cacheKey, $responseData, now()->addHours(2));
        }

        return response()->json([
            'success' => true,
            'data' => $responseData,
        ]);
    }

    /**
     * Build the landed-cost payload shared by the AI-rate and static-rate paths.
     *
     * @param array<string, mixed> $rates
     * @param array<string, mixed> $vehicleInfo
     * @return array<string, mixed>
     */
    protected function buildEstimate(array $rates, float $vehiclePrice, array $vehicleInfo, string $note, string $source): array
    {
        $freight = max(0, (float) ($rates['freight'] ?? 0));
        $insuranceRate = max(0, (float) ($rates['insurance_rate'] ?? 0));
        $customsDutyRate = max(0, (float) ($rates['customs_duty_rate'] ?? 0));
        $portHandling = max(0, (float) ($rates['port_handling'] ?? 0));
        $taxRate = max(0, (float) ($rates['tax_rate'] ?? 0));

        $insurance = $vehiclePrice * $insuranceRate;
        $customsDuty = $vehiclePrice * $customsDutyRate;
        $taxes = $vehiclePrice * $taxRate;
        $additional = $freight + $insurance + $customsDuty + $portHandling + $taxes;
        $totalLandedCost = $vehiclePrice + $additional;

        $percent = fn (float $value): int => $totalLandedCost > 0 ? (int) round($value / $totalLandedCost * 100) : 0;

        return [
            'vehicle_info' => $vehicleInfo,
            'cost_breakdown' => [
                'vehicle_price' => number_format($vehiclePrice, 2),
                'freight' => number_format($freight, 2),
                'insurance' => number_format($insurance, 2),
                'customs_duty' => number_format($customsDuty, 2),
                'port_handling' => number_format($portHandling, 2),
                'taxes' => number_format($taxes, 2),
                'total_landed_cost' => number_format($totalLandedCost, 2),
            ],
            'percentages' => [
                'vehicle_price_percent' => $percent($vehiclePrice),
                'freight_percent' => $percent($freight),
                'insurance_percent' => $percent($insurance),
                'customs_duty_percent' => $percent($customsDuty),
                'port_handling_percent' => $percent($portHandling),
                'taxes_percent' => $percent($taxes),
                'total_additional_percent' => $percent($additional),
            ],
            'indicative_note' => $note,
            'calculation_timestamp' => now(),
            'ai_rates' => [
                'freight' => $freight,
                'insurance_rate' => $insuranceRate,
                'customs_duty_rate' => $customsDutyRate,
                'port_handling' => $portHandling,
                'tax_rate' => $taxRate,
                'reason' => (string) ($rates['reason'] ?? ''),
                'tips' => is_array($rates['tips'] ?? null)
                    ? array_values(array_filter($rates['tips'], 'is_string'))
                    : [],
                'source' => $source,
            ],
        ];
    }

    /**
     * Match a destination against the site's own country/port lists.
     *
     * The country must exist in config('global.countries') because it reaches both the
     * AI prompt and the rate cache key. A port is canonicalised when config knows it and
     * otherwise kept as sanitised text, so a port offered by the AI destination suggester
     * still works.
     *
     * @return array{country: string, port: string}|null
     */
    protected function resolveDestination(string $country, string $port): ?array
    {
        $cleanCountry = $this->sanitizeText($country, 60);
        $cleanPort = $this->sanitizeText($port, 50);

        if ($cleanCountry === '' || $cleanPort === '') {
            return null;
        }

        $resolvedCountry = null;
        foreach ((array) config('global.countries', []) as $name) {
            if (is_string($name) && mb_strtolower(trim($name)) === mb_strtolower($cleanCountry)) {
                $resolvedCountry = trim($name);
                break;
            }
        }

        if ($resolvedCountry === null) {
            return null;
        }

        $portMap = (array) config('ports', []);
        $configuredPorts = (array) ($portMap[$resolvedCountry] ?? []);

        foreach ($configuredPorts as $name) {
            if (is_string($name) && mb_strtolower(trim($name)) === mb_strtolower($cleanPort)) {
                return ['country' => $resolvedCountry, 'port' => trim($name)];
            }
        }

        return ['country' => $resolvedCountry, 'port' => $cleanPort];
    }

    /**
     * Strip control characters, collapse whitespace and bound the length of free text
     * that is about to reach an AI provider or become part of a cache key.
     */
    protected function sanitizeText(string $value, int $max = 60): string
    {
        $value = preg_replace('/[\p{C}]+/u', '', $value) ?? '';
        $value = preg_replace('/\s+/u', ' ', $value) ?? '';

        return mb_substr(trim($value), 0, $max);
    }
}
