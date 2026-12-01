<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\ImportRateSetting;

class EnhancedGeminiAIService
{
    protected $apiKey;
    protected $model;
    protected $temperature;
    protected $maxOutputTokens;

    public function __construct()
    {
        $this->apiKey = config('gemini.api_key');
        $this->model = config('gemini.model', 'gemini-2.5-flash');
        $this->temperature = config('gemini.temperature', 0.7);
        $this->maxOutputTokens = config('gemini.max_output_tokens', 1024);
    }

    /**
     * Send a message to the Gemini AI and get a response.
     *
     * @param string $message The user's message
     * @param array $context Additional context about the request
     * @return string The AI's response
     */
    public function chat(string $message, array $context = []): string
    {
        if (blank($this->apiKey)) {
            Log::warning('Gemini chat requested without GEMINI_API_KEY configured.');
            return 'The AI service is not configured at the moment. Please try again later.';
        }

        try {
            $systemInstruction = $this->getSystemInstruction($context);

            $fullMessage = $systemInstruction . "\n\nUser: " . $message . "\nAssistant:";

            $response = Http::timeout(15)->withHeaders([
                'Content-Type' => 'application/json',
            ])->withQueryParameters([
                'key' => $this->apiKey,
            ])->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent",
                [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                ['text' => $fullMessage]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => $this->temperature,
                        'maxOutputTokens' => $this->maxOutputTokens,
                    ]
                ]
            );

            if ($response->failed()) {
                Log::error('Enhanced Gemini AI API Error: ' . $response->body());
                return 'I apologize, but the AI service is currently unavailable. Please try again later.';
            }

            $data = $response->json();

            if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                return $data['candidates'][0]['content']['parts'][0]['text'];
            }

            return 'I apologize, but I encountered an issue generating the response. Please try again.';

        } catch (\Exception $e) {
            Log::error('Enhanced Gemini AI Exception: ' . $e->getMessage());

            return 'I apologize, but the AI service is currently unavailable. Please try again later or contact support.';
        }
    }

    /**
     * Get system instruction based on context.
     *
     * @param array $context
     * @return string
     */
    protected function getSystemInstruction(array $context = []): string
    {
        $baseInstructions = [
            "You are an AI-powered import advisor for Bwagen, a vehicle import management and marketplace system.",
            "You help buyers with vehicle specifications, import cost estimates, and vehicle recommendations.",
            "You have access to vehicle inventory data including makes, models, prices, and specifications.",
            "You can estimate landed import costs including vehicle price, freight, insurance, customs duty, port handling, and taxes.",
            "You can recommend vehicles based on buyer preferences (budget, make, model, year, fuel type, transmission, destination, usage).",
            "Always clearly identify cost estimates as indicative rather than official customs assessments.",
            "Be helpful, accurate, and provide practical advice for vehicle importers.",
            "If you don't know something specific, say so rather than making up information.",
            "You are currently assisting with the Bwagen vehicle import platform.",
        ];

        $contextInstructions = [];

        if (isset($context['buyer_budget'])) {
            $contextInstructions[] = "Buyer's budget: {$context['buyer_budget']}";
        }

        if (isset($context['buyer_destination'])) {
            $contextInstructions[] = "Destination country: {$context['buyer_destination']}";
        }

        if (isset($context['preferred_make'])) {
            $contextInstructions[] = "Preferred make: {$context['preferred_make']}";
        }

        if (isset($context['preferred_model'])) {
            $contextInstructions[] = "Preferred model: {$context['preferred_model']}";
        }

        if (isset($context['fuel_type'])) {
            $contextInstructions[] = "Fuel type preference: {$context['fuel_type']}";
        }

        if (isset($context['transmission'])) {
            $contextInstructions[] = "Transmission preference: {$context['transmission']}";
        }

        if (isset($context['purpose'])) {
            $contextInstructions[] = "Purpose: {$context['purpose']}";
        }

        $allInstructions = array_merge($baseInstructions);

        if (!empty($contextInstructions)) {
            $allInstructions[] = "Current context: " . implode(', ', $contextInstructions);
        }

        return implode('\n', $allInstructions);
    }

    /**
     * Get detailed import cost breakdown with specific vehicle data.
     *
     * @param float $vehiclePrice The vehicle price
     * @param string $destinationCountry The destination country
     * @param string $destinationPort The destination port
     * @param string $make The vehicle make
     * @param string $model The vehicle model
     * @param int $year The manufacturing year
     * @param string $fuelType The fuel type
     * @param string $transmission The transmission type
     * @return array Detailed cost breakdown
     */
    public function getDetailedImportEstimate(
        float $vehiclePrice,
        string $destinationCountry,
        string $destinationPort,
        string $make = '',
        string $model = '',
        int $year = 0,
        string $fuelType = '',
        string $transmission = ''
    ): array {
        // Rates configured by the admin (falls back to sensible defaults).
        $rates = Cache::rememberForever('import_rates_config', function () {
            $defaults = [
                'freight_rate' => 500,
                'insurance_rate' => 0.015,
                'customs_duty_rate' => 0.25,
                'port_handling' => 200,
                'tax_rate' => 0.15,
            ];

            $setting = ImportRateSetting::find(1);

            return $setting ? $setting->only(array_keys($defaults)) : $defaults;
        });

        // Calculate components
        $freight = (float) $rates['freight_rate'];
        $insurance = $vehiclePrice * (float) $rates['insurance_rate'];
        $customsDuty = $vehiclePrice * (float) $rates['customs_duty_rate'];
        $portHandlingCharges = (float) $rates['port_handling'];
        $taxes = $vehiclePrice * (float) $rates['tax_rate'];

        // Total landed cost
        $totalLandedCost = $vehiclePrice + $freight + $insurance + $customsDuty + $portHandlingCharges + $taxes;

        // Calculate percentages for breakdown
        $freightPercent = ($freight / $totalLandedCost) * 100;
        $insurancePercent = ($insurance / $totalLandedCost) * 100;
        $customsDutyPercent = ($customsDuty / $totalLandedCost) * 100;
        $taxesPercent = ($taxes / $totalLandedCost) * 100;
        $totalAdditionalPercent = (($freight + $insurance + $customsDuty + $portHandlingCharges + $taxes) / $totalLandedCost) * 100;

        return [
            'vehicle_info' => [
                'make' => $make,
                'model' => $model,
                'year' => $year,
                'fuel_type' => $fuelType,
                'transmission' => $transmission,
            ],
            'cost_breakdown' => [
                'vehicle_price' => number_format($vehiclePrice, 2),
                'freight' => number_format($freight, 2),
                'insurance' => number_format($insurance, 2),
                'customs_duty' => number_format($customsDuty, 2),
                'port_handling' => number_format($portHandlingCharges, 2),
                'taxes' => number_format($taxes, 2),
                'total_landed_cost' => number_format($totalLandedCost, 2),
            ],
            'percentages' => [
                'vehicle_price_percent' => round($vehiclePrice / $totalLandedCost * 100),
                'freight_percent' => round($freightPercent),
                'insurance_percent' => round($insurancePercent),
                'customs_duty_percent' => round($customsDutyPercent),
                'port_handling_percent' => round(($portHandlingCharges / $totalLandedCost) * 100),
                'taxes_percent' => round($taxesPercent),
                'total_additional_percent' => round($totalAdditionalPercent),
            ],
            'indicative_note' => 'This is an indicative cost estimate for reference purposes. Actual customs assessments may vary based on specific vehicle details, import regulations, and current duty rates.',
            'calculation_timestamp' => now(),
        ];
    }

    /**
     * Generate a vehicle comparison report.
     *
     * @param array $vehicles Array of vehicle Stock objects
     * @param float $buyerBudget The buyer's budget
     * @param string $buyerDestination The destination country
     * @return string formatted comparison report
     */
    public function generateComparisonReport(array $vehicles, float $buyerBudget, string $buyerDestination = ''): string
    {
        $lines = [];
        $lines[] = "=" . str_repeat("=", 60);
        $lines[] = "BWAREN VEHICLE COMPARISON REPORT";
        $lines[] = "Buyer Budget: \${$buyerBudget}";
        if ($buyerDestination) {
            $lines[] = "Destination: {$buyerDestination}";
        }
        $lines[] = "=" . str_repeat("=", 60);
        $lines[] = "";
        $lines[] = "Top Recommended Vehicles:";
        $lines[] = "-" . str_repeat("-", 60);

        // Sort vehicles by price (low to high within budget)
        $affordableVehicles = array_filter($vehicles, function ($rec) use ($buyerBudget) {
            $price = isset($rec['vehicle']['price']) ? (float) $rec['vehicle']['price'] : 0;
            return $price <= $buyerBudget;
        });

        usort($affordableVehicles, function ($a, $b) {
            $pa = isset($a['vehicle']['price']) ? (float) $a['vehicle']['price'] : 0;
            $pb = isset($b['vehicle']['price']) ? (float) $b['vehicle']['price'] : 0;
            return $pa <=> $pb;
        });

        $i = 0;
        foreach ($affordableVehicles as $rec) {
            $i++;
            $v = isset($rec['vehicle']) ? $rec['vehicle'] : [];
            $stock = isset($rec['stock']) ? $rec['stock'] : null;

            $makes = isset($v['make']) ? $v['make'] : 'Unknown';
            $models = isset($v['model']) ? $v['model'] : 'Unknown';
            $year = isset($v['year']) ? $v['year'] : 'Unknown';
            $price = isset($v['price']) ? $v['price'] : 'N/A';
            $fuel = ($stock && isset($stock->fuel) && $stock->fuel) ? $stock->fuel : 'N/A';
            $transmission = ($stock && isset($stock->transmission) && $stock->transmission) ? $stock->transmission : 'N/A';

            $lines[] = "{$i}. {$makes} {$models} ({$year})";
            $lines[] = "   Price: \${$price} | ";
            $lines[] = "   Year: {$year} | ";
            $lines[] = "   Fuel: {$fuel} | ";
            $lines[] = "   Transmission: {$transmission}";
            $lines[] = "";
        }

        $lines[] = "=" . str_repeat("=", 60);
        $lines[] = "Note: All prices are indicative. Actual import costs will vary.";
        $lines[] = "Based on Google Gemini AI analysis.";

        return implode("\n", $lines);
    }

    /**
     * AI-powered vehicle question answering.
     *
     * @param string $question The user's question
     * @param array $context Context about the buyer and vehicles
     * @return string AI response
     */
    public function answerVehicleQuestion(string $question, array $context = []): string
    {
        // Prepare context for the AI
        $context['purpose'] = 'vehicle_question';

        return $this->chat($question, $context);
    }
}
