<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Services\OpenRouterService;
use Illuminate\Http\Request;

class VehicleAiController extends Controller
{
    protected OpenRouterService $ai;

    public function __construct(OpenRouterService $ai)
    {
        $this->ai = $ai;
    }

    public function ask(Request $request, $id)
    {
        // Only publicly visible stock may be queried through this open endpoint.
        $stock = Stock::with([
            'make', 'model', 'package', 'fcountry', 'fcolor',
            'ffuel', 'fsteering', 'ftransmission', 'fdrive', 'fstock_action',
        ])->where('status', 1)->findOrFail($id);

        $validated = $request->validate([
            'message' => 'required|string|max:2000',
            'history' => 'sometimes|array|max:20',
            'history.*.role' => 'required|string|in:user,assistant',
            'history.*.content' => 'required|string|max:2000',
        ]);

        $message = trim($validated['message']);
        if ($message === '') {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a question.',
            ], 422);
        }

        $history = $validated['history'] ?? [];

        try {
            $answer = $this->ai->vehicleChat($stock, $message, $history);

            return response()->json([
                'success' => true,
                'data' => [
                    'answer' => $answer,
                ],
            ]);
        } catch (\Throwable $e) {
            report($e);

            $isRateLimit = $e->getCode() === 429;
            $status = $isRateLimit ? 429 : 503;
            $msg = config('app.debug') && $isRateLimit
                ? 'All AI providers are rate-limited right now. Please try again shortly or configure an additional provider key.'
                : 'The AI assistant is temporarily unavailable. Please try again in a moment.';

            return response()->json([
                'success' => false,
                'message' => $msg,
            ], $status);
        }
    }
}