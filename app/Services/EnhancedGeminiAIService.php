<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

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

            $response = Http::timeout(15)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    // The key must never travel in the URL: exception messages embed
                    // the full request URL and used to log the live credential.
                    'x-goog-api-key' => (string) $this->apiKey,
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
                Log::error('Enhanced Gemini AI API Error (' . $response->status() . '): '
                    . redact_ai_secrets(mb_substr((string) $response->body(), 0, 500)));
                return 'I apologize, but the AI service is currently unavailable. Please try again later.';
            }

            $data = $response->json();

            if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                return $data['candidates'][0]['content']['parts'][0]['text'];
            }

            return 'I apologize, but I encountered an issue generating the response. Please try again.';

        } catch (\Throwable $e) {
            Log::error('Enhanced Gemini AI Exception: ' . redact_ai_secrets($e->getMessage()));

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

        return implode("\n", $allInstructions);
    }

    /**
     * Generate a vehicle comparison report.
     *
     * This is a deterministic, rule-based ranking summary. It intentionally does
     * not claim to be model output — no AI request is made here.
     *
     * @param array $vehicles Array of recommendation rows from ImportCostController
     * @param float $buyerBudget The buyer's budget
     * @param string $buyerDestination The destination country
     * @return string formatted comparison report
     */
    public function generateComparisonReport(array $vehicles, float $buyerBudget, string $buyerDestination = ''): string
    {
        $lines = [];
        $lines[] = str_repeat('=', 61);
        $lines[] = 'BWAGEN VEHICLE COMPARISON REPORT';
        $lines[] = 'Buyer Budget: $' . number_format($buyerBudget, 2);
        if ($buyerDestination) {
            $lines[] = 'Destination: ' . $buyerDestination;
        }
        $lines[] = str_repeat('=', 61);
        $lines[] = '';
        $lines[] = 'Top Recommended Vehicles:';
        $lines[] = str_repeat('-', 61);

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
            $v = is_array($rec['vehicle'] ?? null) ? $rec['vehicle'] : [];
            $stock = $rec['stock'] ?? null;

            $makes = $v['make'] ?? 'Unknown';
            $models = $v['model'] ?? 'Unknown';
            $year = $v['year'] ?? 'Unknown';
            $price = isset($v['price']) ? number_format((float) $v['price'], 2) : 'N/A';

            // Prefer the labels resolved by the caller; fall back to the relation
            // value when the full model is still attached. Raw column values are
            // field_slug UUIDs and must never be printed.
            $readLabel = function (string $relation, string $column) use ($v, $stock) {
                if (!empty($v[$relation]['value'])) {
                    return $v[$relation]['value'];
                }
                if (is_array($stock) && !empty($stock[$relation]['value'])) {
                    return $stock[$relation]['value'];
                }
                if (is_object($stock) && !empty($stock->{$relation}->value)) {
                    return $stock->{$relation}->value;
                }

                return (string) ($v[$column] ?? '') !== '' && !Str::isUuid((string) $v[$column])
                    ? $v[$column]
                    : 'N/A';
            };

            $fuel = $readLabel('ffuel', 'fuel');
            $transmission = $readLabel('ftransmission', 'transmission');

            $lines[] = "{$i}. {$makes} {$models} ({$year})";
            $lines[] = "   Price: \${$price}";
            $lines[] = "   Year: {$year}";
            $lines[] = "   Fuel: {$fuel}";
            $lines[] = "   Transmission: {$transmission}";
            $lines[] = '';
        }

        if ($i === 0) {
            $lines[] = 'No vehicles fit the stated budget.';
            $lines[] = '';
        }

        $lines[] = str_repeat('=', 61);
        $lines[] = 'Note: All prices are indicative. Actual import costs will vary.';
        $lines[] = 'Ranked by the rule-based scoring engine (budget, make, model,';
        $lines[] = 'year, fuel, transmission, destination). No AI model is called here.';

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
