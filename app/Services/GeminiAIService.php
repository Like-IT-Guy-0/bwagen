<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Http\Client\Response;

class GeminiAIService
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
        try {
            $systemInstruction = $this->getSystemInstruction($context);

            $fullMessage = $systemInstruction . "\n\nUser: " . $message . "\nAssistant:";

            $response = Http::withHeaders([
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
                Log::error('Gemini AI API Error: ' . $response->body());
                return 'I apologize, but the AI service is currently unavailable. Please try again later.';
            }

            $data = $response->json();

            if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                return $data['candidates'][0]['content']['parts'][0]['text'];
            }

            return 'I apologize, but I encountered an issue generating the response. Please try again.';

        } catch (\Exception $e) {
            Log::error('Gemini AI Exception: ' . $e->getMessage());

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
        $instructions = [
            "You are an AI-powered import advisor for Bwagen, a vehicle import management and marketplace system.",
            "You help buyers with vehicle specifications, import cost estimates, and vehicle recommendations.",
            "You have access to vehicle inventory data including makes, models, prices, and specifications.",
            "You can estimate landed import costs including vehicle price, freight, insurance, customs duty, port handling, and taxes.",
            "You can recommend vehicles based on buyer preferences (budget, make, model, year, fuel type, transmission, destination, usage).",
            "Always clearly identify cost estimates as indicative rather than official customs assessments.",
            "Be helpful, accurate, and provide practical advice for vehicle importers.",
            "If you don't know something specific, say so rather than making up information.",
        ];

        // Add context-specific instructions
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

        $allInstructions = $instructions;

        if (!empty($contextInstructions)) {
            $allInstructions[] = "Current context: " . implode(', ', $contextInstructions);
        }

        return implode('\n', $allInstructions);
    }

    /**
     * Estimate import cost for a vehicle.
     *
     * @param float $vehiclePrice The vehicle price
     * @param string $destinationCountry The destination country
     * @param string $destinationPort The destination port
     * @param array $vehicleSpecs Vehicle specifications
     * @return array Estimated cost breakdown
     */
    public function estimateImportCost(float $vehiclePrice, string $destinationCountry, string $destinationPort, array $vehicleSpecs = []): array
    {
        // Base rates - these can be configured by admin
        $freightRate = 500;      // Base freight rate
        $insuranceRate = 0.015;  // 1.5% of vehicle price
        $customsDutyRate = 0.25; // 25% default customs duty
        $portHandling = 200;     // Port handling charges
        $taxRate = 0.15;         // 15% tax rate

        // Calculate components
        $freight = $freightRate;
        $insurance = $vehiclePrice * $insuranceRate;
        $customsDuty = $vehiclePrice * $customsDutyRate;
        $portHandlingCharges = $portHandling;
        $taxes = $vehiclePrice * $taxRate;

        // Total landed cost
        $totalLandedCost = $vehiclePrice + $freight + $insurance + $customsDuty + $portHandlingCharges + $taxes;

        // Calculate percentages for breakdown
        $freightPercent = ($freight / $totalLandedCost) * 100;
        $insurancePercent = ($insurance / $totalLandedCost) * 100;
        $customsDutyPercent = ($customsDuty / $totalLandedCost) * 100;
        $taxesPercent = ($taxes / $totalLandedCost) * 100;
        $profitMarginPercent = (($freight + $insurance + $customsDuty + $portHandlingCharges + $taxes) / $totalLandedCost) * 100;

        return [
            'vehicle_price' => number_format($vehiclePrice, 2),
            'freight' => number_format($freight, 2),
            'insurance' => number_format($insurance, 2),
            'customs_duty' => number_format($customsDuty, 2),
            'port_handling' => number_format($portHandlingCharges, 2),
            'taxes' => number_format($taxes, 2),
            'total_landed_cost' => number_format($totalLandedCost, 2),
            'breakdown' => [
                'vehicle_price_percent' => round($vehiclePrice / $totalLandedCost * 100),
                'freight_percent' => round($freightPercent),
                'insurance_percent' => round($insurancePercent),
                'customs_duty_percent' => round($customsDutyPercent),
                'port_handling_percent' => round(($portHandlingCharges / $totalLandedCost) * 100),
                'taxes_percent' => round($taxesPercent),
            ],
            'indicative_note' => 'This is an indicative cost estimate for reference purposes. Actual customs assessments may vary.',
        ];
    }

    /**
     * Get vehicle recommendation with matching score.
     *
     * @param float $budget The buyer's budget
     * @param string $preferredMake The preferred make
     * @param string $preferredModel The preferred model
     * @param int $preferredYear The preferred manufacturing year
     * @param string $fuelType The fuel type preference
     * @param string $transmission The transmission preference
     * @param string $destinationCountry The destination country
     * @return array Recommended vehicles with scores and explanations
     */
    public function getVehicleRecommendations(
        float $budget,
        string $preferredMake = '',
        string $preferredModel = '',
        int $preferredYear = 0,
        string $fuelType = '',
        string $transmission = '',
        string $destinationCountry = ''
    ): array {
        // In a real implementation, this would query the database
        // For now, we'll use the existing Stock model to get vehicles

        $vehicles = \App\Models\Stock::with(['make', 'model', 'fcountry', 'ffuel', 'ffuel'])
            ->where('status', 1)
            ->get();

        $recommendations = [];

        foreach ($vehicles as $stock) {
            $score = 0;
            $reasons = [];

            // Budget check
            if ($stock->price <= $budget) {
                $score += 30;
                $reasons[] = 'Within your budget';
            } else {
                $score -= 20;
                $reasons[] = 'Exceeds your budget';
            }

            // Make match
            if ($preferredMake && strtolower($stock->make->name) === strtolower($preferredMake)) {
                $score += 25;
                $reasons[] = "Matches your preferred make: {$stock->make->name}";
            }

            // Model match
            if ($preferredModel && strtolower($stock->model->name ?? '') === strtolower($preferredModel)) {
                $score += 25;
                $reasons[] = "Matches your preferred model: {$stock->model->name}";
            }

            // Year proximity
            if ($preferredYear > 0 && $stock->manufacture_year) {
                $yearDiff = abs($stock->manufacture_year - $preferredYear);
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
                    'max_score' => 150,
                    'reasons' => $reasons,
                    'vehicle' => [
                        'make' => $stock->make->name ?? 'Unknown',
                        'model' => $stock->model->name ?? 'Unknown',
                        'year' => $stock->manufacture_year,
                        'price' => $stock->price,
                        'title_image' => $stock->title_image,
                    ],
                ];
            }
        }

        // Sort by score descending
        usort($recommendations, fn($a, $b) => $b['score'] <=> $a['score']);

        // Return top 5 recommendations
        return array_slice($recommendations, 0, 5);
    }
}