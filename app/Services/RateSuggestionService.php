<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\ImportCostHistory;

class RateSuggestionService
{
    protected $apiKey;
    protected $model;

    public function __construct()
    {
        $this->apiKey = config('gemini.api_key');
        $this->model = config('gemini.model', 'gemini-2.5-flash');
    }

    /**
     * Use AI to suggest optimal import rates based on historical data.
     *
     * @param array $historicalData Historical cost estimates
     * @return array Suggested rates with explanations
     */
    public function suggestRates(array $historicalData = []): array
    {
        if (blank($this->apiKey)) {
            return $this->getDefaultSuggestions();
        }

        try {
            // Get historical data if not provided
            if (empty($historicalData)) {
                $historicalData = ImportCostHistory::orderBy('created_at', 'desc')
                    ->take(20)
                    ->get()
                    ->toArray();
            }

            // Build context for AI
            $context = $this->buildContext($historicalData);

            $prompt = "Based on the following historical import cost data and market analysis, suggest optimal import rates for Bwagen vehicle import management system.\n\n";
            $prompt .= "Historical Data:\n" . $context . "\n\n";
            $prompt .= "Please suggest the following rates (as decimal values) and provide detailed reasoning:\n";
            $prompt .= "1. Freight rate (USD) - base ocean freight cost\n";
            $prompt .= "2. Insurance rate (decimal, e.g. 0.015 for 1.5%) - percentage of vehicle price\n";
            $prompt .= "3. Customs duty rate (decimal, e.g. 0.25 for 25%) - percentage of vehicle price\n";
            $prompt .= "4. Port handling charges (USD) - fixed port fees\n";
            $prompt .= "5. Tax rate (decimal, e.g. 0.15 for 15%) - applicable taxes percentage\n\n";
            $prompt .= "Consider:\n";
            $prompt .= "- Historical average costs and trends\n";
            $prompt .= "- Destination country variations\n";
            $prompt .= "- Market trends for vehicle imports\n";
            $prompt .= "- Reasonable profit margins\n";
            $prompt .= "- Seasonal shipping rate fluctuations\n\n";
            $prompt .= "Respond in JSON format with keys: freight_rate, insurance_rate, customs_duty_rate, port_handling, tax_rate, explanation, market_analysis, and recommendations.\n";
            $prompt .= "The explanation should be detailed (2-3 sentences).\n";
            $prompt .= "market_analysis should describe current trends.\n";
            $prompt .= "recommendations should be an array of 2-3 actionable tips.\n";
            $prompt .= "All rates should be reasonable for international vehicle imports.\n";

            $response = Http::timeout(15)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    // Header, not query string: provider exception messages embed
                    // the full URL and would log the credential.
                    'x-goog-api-key' => (string) $this->apiKey,
                ])->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent",
                    [
                        'contents' => [
                            [
                                'role' => 'user',
                                'parts' => [
                                    ['text' => $prompt]
                                ]
                            ]
                        ],
                        'generationConfig' => [
                            'temperature' => 0.5,
                            'maxOutputTokens' => 512,
                        ]
                    ]
                );

            if ($response->failed()) {
                Log::error('Rate Suggestion AI Error (' . $response->status() . '): '
                    . redact_ai_secrets(mb_substr((string) $response->body(), 0, 500)));
                return $this->getDefaultSuggestions();
            }

            $data = $response->json();

            if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                $text = $data['candidates'][0]['content']['parts'][0]['text'];

                // Try to extract JSON from the response
                if (preg_match('/\{[^}]+\}/s', $text, $matches)) {
                    $suggested = json_decode($matches[0], true);
                    if ($suggested && isset($suggested['freight_rate'])) {
                        return [
                            'success' => true,
                            'rates' => [
                                'freight_rate' => (float) $suggested['freight_rate'],
                                'insurance_rate' => (float) $suggested['insurance_rate'],
                                'customs_duty_rate' => (float) $suggested['customs_duty_rate'],
                                'port_handling' => (float) $suggested['port_handling'],
                                'tax_rate' => (float) $suggested['tax_rate'],
                            ],
                            'explanation' => $suggested['explanation'] ?? 'AI-suggested rates based on historical data and market analysis.',
                            'market_analysis' => $suggested['market_analysis'] ?? 'Current market rates are stable for international vehicle imports.',
                            'recommendations' => $suggested['recommendations'] ?? ['Review rates quarterly', 'Monitor shipping costs'],
                            'source' => 'ai',
                        ];
                    }
                }
            }

            return $this->getDefaultSuggestions();

        } catch (\Throwable $e) {
            Log::error('Rate Suggestion Exception: ' . redact_ai_secrets($e->getMessage()));
            return $this->getDefaultSuggestions();
        }
    }

    /**
     * Build context string from historical data.
     *
     * @param array $data
     * @return string
     */
    protected function buildContext(array $data): string
    {
        if (empty($data)) {
            return "No historical data available. Using industry standard defaults.";
        }

        $lines = [];
        $totalPrice = 0;
        $totalLanded = 0;
        $count = 0;

        foreach ($data as $item) {
            if (is_array($item)) {
                $price = isset($item['vehicle_price']) ? (float) $item['vehicle_price'] : 0;
                $landed = isset($item['total_landed_cost']) ? (float) $item['total_landed_cost'] : 0;
                $country = isset($item['destination_country']) ? $item['destination_country'] : 'Unknown';

                if ($price > 0) {
                    $totalPrice += $price;
                    $totalLanded += $landed;
                    $count++;
                    $lines[] = "- Vehicle: \${$price}, Destination: {$country}, Total Landed: \${$landed}";
                }
            }
        }

        if ($count > 0) {
            $avgPrice = $totalPrice / $count;
            $avgLanded = $totalLanded / $count;
            $avgAdditional = $avgLanded - $avgPrice;

            $lines[] = "\nSummary:";
            $lines[] = "- Total estimates: {$count}";
            $lines[] = "- Average vehicle price: \${$avgPrice}";
            $lines[] = "- Average total landed cost: \${$avgLanded}";
            $lines[] = "- Average additional costs: \${$avgAdditional}";
            $lines[] = "- Additional cost percentage: " . round(($avgAdditional / $avgPrice) * 100, 1) . "%";
        }

        return implode("\n", $lines);
    }

    /**
     * Get default rate suggestions when AI is unavailable.
     *
     * @return array
     */
    protected function getDefaultSuggestions(): array
    {
        return [
            'success' => true,
            'rates' => [
                'freight_rate' => 500,
                'insurance_rate' => 0.015,
                'customs_duty_rate' => 0.25,
                'port_handling' => 200,
                'tax_rate' => 0.15,
            ],
            'explanation' => 'Default industry-standard rates. AI suggestion unavailable (billing required).',
            'market_analysis' => 'Rates are based on industry averages for international vehicle imports.',
            'recommendations' => ['Enable billing for AI-powered suggestions', 'Review rates quarterly', 'Monitor shipping costs'],
            'source' => 'default',
        ];
    }
}
