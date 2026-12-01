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
    protected $gemini;
    protected $enhancedGemini;

    public function __construct()
    {
        $this->gemini = new \App\Services\GeminiAIService();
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
            'vehicle_price' => 'required|numeric|min:0',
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

        $vehiclePrice = $request->input('vehicle_price');
        $destinationCountry = $request->input('destination_country');
        $destinationPort = $request->input('destination_port');
        $makeId = $request->input('make_id');
        $modelId = $request->input('model_id');
        $year = $request->input('year');
        $fuelType = $request->input('fuel_type');
        $transmission = $request->input('transmission');
        $originCountry = (string) $request->input('origin_country', '');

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

        if (is_array($rates)) {
            $freight = (float) $rates['freight'];
            $insuranceRate = (float) $rates['insurance_rate'];
            $customsDutyRate = (float) $rates['customs_duty_rate'];
            $portHandling = (float) $rates['port_handling'];
            $taxRate = (float) $rates['tax_rate'];

            $insurance = $vehiclePrice * $insuranceRate;
            $customsDuty = $vehiclePrice * $customsDutyRate;
            $taxes = $vehiclePrice * $taxRate;

            $totalLandedCost = $vehiclePrice + $freight + $insurance + $customsDuty + $portHandling + $taxes;

            $costEstimate = [
                'vehicle_info' => [
                    'make' => $makeName,
                    'model' => $modelName,
                    'year' => (int) ($year ?: 0),
                    'fuel_type' => (string) ($fuelType ?: ''),
                    'transmission' => (string) ($transmission ?: ''),
                ],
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
                    'vehicle_price_percent' => $totalLandedCost > 0 ? round($vehiclePrice / $totalLandedCost * 100) : 0,
                    'freight_percent' => $totalLandedCost > 0 ? round($freight / $totalLandedCost * 100) : 0,
                    'insurance_percent' => $totalLandedCost > 0 ? round($insurance / $totalLandedCost * 100) : 0,
                    'customs_duty_percent' => $totalLandedCost > 0 ? round($customsDuty / $totalLandedCost * 100) : 0,
                    'port_handling_percent' => $totalLandedCost > 0 ? round($portHandling / $totalLandedCost * 100) : 0,
                    'taxes_percent' => $totalLandedCost > 0 ? round($taxes / $totalLandedCost * 100) : 0,
                    'total_additional_percent' => $totalLandedCost > 0 ? round(($freight + $insurance + $customsDuty + $portHandling + $taxes) / $totalLandedCost * 100) : 0,
                ],
                'indicative_note' => 'Indicative estimate using AI-suggested, destination-specific rates. Actual customs assessments may vary.',
                'calculation_timestamp' => now(),
                'ai_rates' => [
                    'freight' => $freight,
                    'insurance_rate' => $insuranceRate,
                    'customs_duty_rate' => $customsDutyRate,
                    'port_handling' => $portHandling,
                    'tax_rate' => $taxRate,
                    'reason' => $rates['reason'] ?? '',
                    'tips' => $rates['tips'] ?? [],
                    'source' => 'ai',
                ],
            ];
        } else {
            // Fallback to realistic, destination-specific static rates (no AI).
            $rates = $ai->staticRates($destinationCountry, $destinationPort);
            $freight = (float) $rates['freight'];
            $insuranceRate = (float) $rates['insurance_rate'];
            $customsDutyRate = (float) $rates['customs_duty_rate'];
            $portHandling = (float) $rates['port_handling'];
            $taxRate = (float) $rates['tax_rate'];

            $insurance = $vehiclePrice * $insuranceRate;
            $customsDuty = $vehiclePrice * $customsDutyRate;
            $taxes = $vehiclePrice * $taxRate;
            $totalLandedCost = $vehiclePrice + $freight + $insurance + $customsDuty + $portHandling + $taxes;

            $costEstimate = [
                'vehicle_info' => [
                    'make' => $makeName,
                    'model' => $modelName,
                    'year' => (int) ($year ?: 0),
                    'fuel_type' => (string) ($fuelType ?: ''),
                    'transmission' => (string) ($transmission ?: ''),
                ],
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
                    'vehicle_price_percent' => $totalLandedCost > 0 ? round($vehiclePrice / $totalLandedCost * 100) : 0,
                    'freight_percent' => $totalLandedCost > 0 ? round($freight / $totalLandedCost * 100) : 0,
                    'insurance_percent' => $totalLandedCost > 0 ? round($insurance / $totalLandedCost * 100) : 0,
                    'customs_duty_percent' => $totalLandedCost > 0 ? round($customsDuty / $totalLandedCost * 100) : 0,
                    'port_handling_percent' => $totalLandedCost > 0 ? round($portHandling / $totalLandedCost * 100) : 0,
                    'taxes_percent' => $totalLandedCost > 0 ? round($taxes / $totalLandedCost * 100) : 0,
                    'total_additional_percent' => $totalLandedCost > 0 ? round(($freight + $insurance + $customsDuty + $portHandling + $taxes) / $totalLandedCost * 100) : 0,
                ],
                'indicative_note' => 'Indicative estimate using destination-specific average rates. Actual customs assessments may vary.',
                'calculation_timestamp' => now(),
                'ai_rates' => [
                    'freight' => $freight,
                    'insurance_rate' => $insuranceRate,
                    'customs_duty_rate' => $customsDutyRate,
                    'port_handling' => $portHandling,
                    'tax_rate' => $taxRate,
                    'reason' => $rates['reason'] ?? '',
                    'tips' => $rates['tips'] ?? [],
                    'source' => 'static',
                ],
            ];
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

        // Get vehicles from database
        $vehicles = Stock::with(['make', 'model', 'fcountry', 'ffuel', 'ffuel'])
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

            // Fuel type match
            if ($fuelType && $stock->fuel && strtolower($stock->fuel) === strtolower($fuelType)) {
                $score += 15;
                $reasons[] = "{$stock->fuel} fuel type";
            }

            // Transmission match
            if ($transmission && $stock->transmission && strtolower($stock->transmission) === strtolower($transmission)) {
                $score += 15;
                $reasons[] = "{$stock->transmission} transmission";
            }

            // Destination country
            if ($destinationCountry && $stock->country && strtolower($stock->country) === strtolower($destinationCountry)) {
                $score += 20;
                $reasons[] = "Available in {$stock->country}";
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
                    ],
                ];
            }
        }

        // Sort by score descending
        usort($recommendations, fn($a, $b) => $b['score'] <=> $a['score']);

        // Return top 5 recommendations
        $topRecommendations = array_slice($recommendations, 0, 5);

        // Slim down the payload: keep only what the frontend needs.
        foreach ($topRecommendations as &$rec) {
            $rec['stock'] = [
                'id' => isset($rec['stock']['id']) ? $rec['stock']['id'] : null,
                'title_image' => isset($rec['stock']['title_image']) ? $rec['stock']['title_image'] : null,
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
     * Conversational AI assistant for vehicle/import questions.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function chat(Request $request)
    {
        $validator = validator()->make($request->all(), [
            'message' => 'required|string|max:2000',
            'context' => 'sometimes|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $message = $request->input('message');
        $context = [];

        if ($request->has('context')) {
            $context = json_decode($request->input('context'), true) ?? [];
        }

        // Use enhanced Gemini service for richer responses
        $response = $this->enhancedGemini->chat($message, $context);

        return response()->json([
            'success' => true,
            'data' => [
                'response' => $response,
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

        $country = $request->input('country', '');
        $port = $request->input('port', '');
        $price = $request->input('vehicle_price');
        $make = $request->input('vehicle_make', '');
        $model = $request->input('vehicle_model', '');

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

        // Cache: return instantly if we've already computed this suggestion.
        $cacheKey = 'suggest_dest_' . md5(($country ?: '') . '|' . ($port ?: '') . '|' . ($make ?: '') . '|' . ($model ?: '') . '|' . ($price ?: ''));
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

        // Only cache when AI succeeded (or is intentionally disabled) so transient outages aren't cached for hours.
        if ($aiSucceeded) {
            \Illuminate\Support\Facades\Cache::put($cacheKey, $responseData, now()->addHours(6));
        }

        return response()->json([
            'success' => true,
            'data' => $responseData,
        ]);
    }

    /**
     * Get AI-powered vehicle question answer.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function vehicleQuestion(Request $request)
    {
        $validator = validator()->make($request->all(), [
            'question' => 'required|string|max:2000',
            'budget' => 'sometimes|numeric|min:0',
            'destination' => 'sometimes|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $question = $request->input('question');
        $budget = $request->input('budget');
        $destination = $request->input('destination');

        $context = [];
        if ($budget) {
            $context['buyer_budget'] = $budget;
        }
        if ($destination) {
            $context['buyer_destination'] = $destination;
        }

        $response = $this->enhancedGemini->answerVehicleQuestion($question, $context);

        return response()->json([
            'success' => true,
            'data' => [
                'response' => $response,
            ],
        ]);
    }
}
