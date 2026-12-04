<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RateSuggestionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\ImportCostHistory;
use App\Models\ImportRateSetting;
use App\Models\User;

class ImportRateController extends Controller
{
    protected $rates;
    protected $rateSuggester;

    public function __construct()
    {
        $this->rateSuggester = new RateSuggestionService();
        // Default rates that can be overridden
        $this->rates = [
            'freight_rate' => 500,
            'insurance_rate' => 0.015,
            'customs_duty_rate' => 0.25,
            'port_handling' => 200,
            'tax_rate' => 0.15,
        ];
    }

    /**
     * Get current import rates.
     * Check database first, fall back to defaults/cache.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRates()
    {
        $rates = $this->configuredRates();

        return response()->json([
            'success' => true,
            'data' => $rates,
        ]);
    }

    /**
     * Update import rates.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateRates(Request $request)
    {
        $validator = validator()->make($request->all(), [
            'freight_rate' => 'sometimes|numeric|min:0',
            'insurance_rate' => 'sometimes|numeric|min:0',
            'customs_duty_rate' => 'sometimes|numeric|min:0|max:1',
            'port_handling' => 'sometimes|numeric|min:0',
            'tax_rate' => 'sometimes|numeric|min:0|max:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $this->rates = [
            'freight_rate' => $request->input('freight_rate', 500),
            'insurance_rate' => $request->input('insurance_rate', 0.015),
            'customs_duty_rate' => $request->input('customs_duty_rate', 0.25),
            'port_handling' => $request->input('port_handling', 200),
            'tax_rate' => $request->input('tax_rate', 0.15),
        ];

        ImportRateSetting::updateOrCreate(['id' => 1], $this->rates);
        Cache::forever('import_rates_config', $this->rates);
        // Public estimates read this key; drop it so the saved rates apply at once.
        Cache::forget('import_rate_admin_overrides_v1');

        return response()->json([
            'success' => true,
            'message' => 'Import rates updated successfully',
            'data' => $this->rates,
        ]);
    }

    /**
     * Get cost history.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getHistory()
    {
        $histories = ImportCostHistory::with('user')
            ->orderBy('created_at', 'desc')
            ->take(50)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'history' => $histories->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'vehicle_price' => $item->vehicle_price,
                        'destination_country' => $item->destination_country,
                        'destination_port' => $item->destination_port,
                        'total_landed_cost' => $item->total_landed_cost,
                        'notes' => $item->notes,
                        'created_by' => $item->user ? $item->user->name : 'System',
                        'created_at' => $item->created_at->format('M d, Y H:i'),
                    ];
                })->toArray(),
                'total_count' => ImportCostHistory::count(),
            ],
        ]);
    }

    /**
     * Save a cost estimate to history.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function saveToHistory(Request $request)
    {
        $validator = validator()->make($request->all(), [
            'vehicle_price' => 'required|numeric|min:0',
            'destination_country' => 'required|string',
            'destination_port' => 'required|string',
            'freight' => 'nullable|numeric|min:0',
            'insurance' => 'nullable|numeric|min:0',
            'customs_duty' => 'nullable|numeric|min:0',
            'port_handling' => 'nullable|numeric|min:0',
            'taxes' => 'nullable|numeric|min:0',
            'total_landed_cost' => 'required|numeric|min:0',
            'notes' => 'sometimes|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Get the current user if authenticated
        $userId = auth()->id() ?? null;
        $user = $userId ? User::find($userId) : null;

        // Save to database
        $history = ImportCostHistory::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'vehicle_price' => $request->input('vehicle_price'),
            'destination_country' => $request->input('destination_country'),
            'destination_port' => $request->input('destination_port'),
            'freight' => $request->input('freight'),
            'insurance' => $request->input('insurance'),
            'customs_duty' => $request->input('customs_duty'),
            'port_handling' => $request->input('port_handling'),
            'taxes' => $request->input('taxes'),
            'total_landed_cost' => $request->input('total_landed_cost'),
            'notes' => $request->input('notes'),
            'user_id' => $userId,
        ]);

        // Also update cache with latest estimate
        Cache::put('latest_import_estimate', $request->all(), 3600);

        return response()->json([
            'success' => true,
            'message' => 'Cost estimate saved to history',
            'data' => [
                'id' => $history->id,
                'created_at' => $history->created_at->format('M d, Y H:i'),
            ],
        ]);
    }

    /**
     * Get AI-suggested import rates based on historical data.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function suggestRates(Request $request)
    {
        $suggestion = $this->rateSuggester->suggestRates();

        return response()->json($suggestion);
    }

    protected function configuredRates(): array
    {
        return Cache::rememberForever('import_rates_config', function () {
            $setting = ImportRateSetting::find(1);

            return $setting
                ? $setting->only(array_keys($this->rates))
                : $this->rates;
        });
    }
}
