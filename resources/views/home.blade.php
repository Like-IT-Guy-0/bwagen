@extends('layouts.app')

@php
    /**
     * Dashboard view model.
     *
     * Everything here is reshaped from the variables HomeController@index already passes in — no
     * extra queries and no invented figures. Sparse MONTH()/DATE() groupings are padded with the
     * honest zero, label lookups that resolve to NULL are excluded rather than charted as blank
     * slices, and every widget that ends up with nothing to show renders an empty state.
     */
    $bwCurrency = (string) (config('global.amount_currency') ?: 'PKR');

    $bwUser = Auth::user();
    $bwRole = ($bwUser && isset($bwUser->roles) && $bwUser->roles->isNotEmpty())
        ? strtolower((string) ($bwUser->roles[0]->name ?? ''))
        : '';
    $bwIsAdminRole = in_array($bwRole, ['admin', 'super admin', 'super-admin'], true);

    $bwMonths = is_array($months ?? null) ? $months : [];

    // MONTH(created_at) only returns the months that actually have rows, so a raw implode() would
    // hand the chart a 1-point series against a 12-label axis.
    $bwMonthSeries = function ($byMonth) {
        $byMonth = is_array($byMonth) ? $byMonth : [];
        $out = [];
        for ($m = 1; $m <= 12; $m++) {
            $out[] = (int) ($byMonth[$m] ?? $byMonth[(string) $m] ?? 0);
        }
        return $out;
    };

    $bwMakesMonthly = $bwMonthSeries($makesByMonth ?? []);
    $bwModelsMonthly = $bwMonthSeries($modelsByMonth ?? []);
    $bwPackagesMonthly = $bwMonthSeries($packagesByMonth ?? []);

    $bwRunning = function (array $series) {
        $run = 0;
        return array_map(static function ($v) use (&$run) {
            $run += (int) $v;
            return $run;
        }, $series);
    };

    // Label-only coercion for the DATE(created_at) groupings: the controller plucks just the counts,
    // so the dates themselves are not available and cannot be charted on a truthful axis. Their
    // cardinality is surfaced as a caption instead.
    $bwBatchCount = function ($values) {
        return is_array($values) ? count(array_filter($values, static fn ($v) => (int) $v > 0)) : 0;
    };

    $bwGrowthBatches = [
        'makes' => $bwBatchCount($makesGrowth ?? []),
        'models' => $bwBatchCount($modelsGrowth ?? []),
        'packages' => $bwBatchCount($packagesGrowth ?? []),
    ];

    $bwGroups = function ($rows, string $key, bool $upper = false) {
        return collect($rows instanceof \Illuminate\Support\Collection ? $rows->all() : ($rows ?? []))
            ->map(function ($row) use ($key, $upper) {
                $raw = is_object($row) ? ($row->{$key} ?? null) : ($row[$key] ?? null);
                $label = trim((string) $raw);
                if ($label === '') {
                    // Single placeholder for "no label came back", compared case-insensitively below.
                    $label = $upper ? 'UNSPECIFIED' : 'Unspecified';
                } elseif ($upper) {
                    $label = mb_strtoupper($label);
                }

                $count = is_object($row) ? ($row->count ?? 0) : ($row['count'] ?? 0);

                return ['label' => $label, 'count' => (int) $count];
            })
            ->sortByDesc('count')
            ->values();
    };

    // Drop the "no label" placeholder from a chart series, whatever casing it came with.
    $bwRealLabels = fn (\Illuminate\Support\Collection $rows) => $rows
        ->reject(fn (array $row) => in_array(mb_strtolower($row['label']), ['unspecified', 'uncategorized'], true))
        ->values();

    $bwFuelRows = $bwGroups($stockCountByFuel ?? [], 'fuel');
    $bwCountryRows = $bwGroups($stockCountByCountry ?? [], 'country');

    // stocks.category is a comma-joined list of sections.id values, so the controller labels it
    // through the sections table. A stock can sit in several sections at once, so the group counts
    // are section assignments; the distinct record counts come from the controller's totals.
    $bwCategoryRows = $bwRealLabels($bwGroups($stockCountByCategory ?? [], 'category'));

    $bwStockTotal = (int) collect($stockCountByFuel instanceof \Illuminate\Support\Collection ? $stockCountByFuel->all() : (array) $stockCountByFuel)->sum('count');
    $bwCategoryAssignments = (int) $bwCategoryRows->sum('count');
    $bwCategoryStockTotal = isset($stockCategoriesTotal) ? (int) $stockCategoriesTotal : $bwStockTotal;
    $bwCategoryUnknown = isset($stockCategoriesUncategorized)
        ? max(0, (int) $stockCategoriesUncategorized)
        : max(0, $bwCategoryStockTotal - $bwCategoryAssignments);
    $bwCategoryCategorised = max(0, $bwCategoryStockTotal - $bwCategoryUnknown);
    // Chart rows keep the real groups first (largest first) with the unset bucket last.
    $bwCategoryChart = $bwCategoryRows->concat($bwCategoryUnknown > 0
        ? [['label' => 'Uncategorized', 'count' => $bwCategoryUnknown]]
        : [])->values();

    $bwFloats = function ($values) {
        $out = [];
        foreach ($values as $value) {
            if (is_numeric($value) && (float) $value > 0) {
                $out[] = (float) $value;
            }
        }
        return $out;
    };

    $bwPrices = new \Illuminate\Support\Collection(
        $bwFloats(collect($priceDistribution instanceof \Illuminate\Support\Collection ? $priceDistribution->all() : (array) $priceDistribution)
            ->map(fn ($row) => is_object($row) ? ($row->price ?? null) : ($row['price'] ?? null))
            ->all())
    );

    $bwScatter = collect($priceVsMileage instanceof \Illuminate\Support\Collection ? $priceVsMileage->all() : (array) $priceVsMileage)
        ->map(function ($row) {
            $price = is_object($row) ? ($row->price ?? null) : ($row['price'] ?? null);
            $mileage = is_object($row) ? ($row->mileage ?? null) : ($row['mileage'] ?? null);

            if (! is_numeric($price) || ! is_numeric($mileage) || (float) $price <= 0) {
                return null;
            }

            return [(float) $price, (float) $mileage];
        })
        ->filter()
        ->values();

    $bwMedian = function (array $values) {
        if (! $values) {
            return null;
        }
        sort($values);
        $mid = (int) floor(count($values) / 2);

        return count($values) % 2 === 1 ? $values[$mid] : ($values[$mid - 1] + $values[$mid]) / 2;
    };

    $bwMedianPrice = $bwMedian($bwPrices->all());
    $bwMinPrice = $bwPrices->min();
    $bwMaxPrice = $bwPrices->max();

    // Short currency phrasing for pills and captions, so 6230000 never reads as a bare number.
    $bwCompactMoney = function ($value) use ($bwCurrency) {
        $value = (float) $value;
        $figure = static function (float $n, int $dp, string $suffix) {
            return rtrim(rtrim(number_format($n, $dp, '.', ''), '0'), '.') . $suffix;
        };

        if ($value >= 1000000) {
            return $bwCurrency . ' ' . $figure($value / 1000000, 2, 'M');
        }
        if ($value >= 1000) {
            return $bwCurrency . ' ' . $figure($value / 1000, 1, 'K');
        }

        return $bwCurrency . ' ' . number_format($value);
    };

    // leads.status is a nullable tinyint and nothing in the app renames it: the contact form relies on
    // the column default of 1, every helper treats status = 1 as usable, and each admin list prints
    // "Active" for a live row. Those are the labels mirrored here; anything unexpected keeps its value
    // instead of being mislabelled.
    $bwLeadStatus = collect($leadsByStatus instanceof \Illuminate\Support\Collection ? $leadsByStatus->all() : (array) $leadsByStatus)
        ->map(function ($row) {
            $raw = is_object($row) ? ($row->status ?? null) : ($row['status'] ?? null);
            $count = (int) (is_object($row) ? ($row->count ?? 0) : ($row['count'] ?? 0));
            $value = $raw === null ? '' : trim((string) $raw);

            if ($value === '') {
                $label = 'Not set';
            } elseif ((int) $value === 1) {
                $label = 'Active';
            } elseif ((int) $value === 0) {
                $label = 'Inactive';
            } else {
                $label = 'Status ' . $value;
            }

            return ['label' => $label, 'count' => $count];
        })
        ->sortByDesc('count')
        ->values();

    $bwLeadTotal = (int) collect($leadsByStatus instanceof \Illuminate\Support\Collection ? $leadsByStatus->all() : (array) $leadsByStatus)->sum('count');

    $bwLeadRows = collect($leadsByCountry instanceof \Illuminate\Support\Collection ? $leadsByCountry->all() : (array) $leadsByCountry)
        ->map(function ($row) {
            $country = trim((string) (is_object($row) ? ($row->destination_country ?? '') : ($row['destination_country'] ?? '')));

            return [
                'label' => $country === '' ? 'Not specified' : $country,
                'count' => (int) (is_object($row) ? ($row->count ?? 0) : ($row['count'] ?? 0)),
            ];
        })
        ->sortByDesc('count')
        ->values();

    $bwLeadTop = $bwLeadRows->isNotEmpty() ? $bwLeadRows[0]['label'] : null;

    // "2026-09" is a grouping key, not a label - the axis reads as a month name instead.
    $bwMonthLabel = function (string $value): string {
        if (! preg_match('/^\d{4}-\d{1,2}$/', trim($value))) {
            return $value;
        }
        try {
            return \Illuminate\Support\Carbon::createFromFormat('Y-m', trim($value))->format('M Y');
        } catch (\Throwable $e) {
            return $value;
        }
    };

    $bwLeadMonths = collect($leadsByMonth instanceof \Illuminate\Support\Collection ? $leadsByMonth->all() : (array) $leadsByMonth)
        ->sortBy(fn ($row) => (string) (is_object($row) ? ($row->month ?? '') : ($row['month'] ?? '')))
        ->map(function ($row) use ($bwMonthLabel) {
            $month = (string) (is_object($row) ? ($row->month ?? '') : ($row['month'] ?? ''));

            return [
                'label' => $bwMonthLabel($month),
                'count' => (int) (is_object($row) ? ($row->count ?? 0) : ($row['count'] ?? 0)),
            ];
        })
        ->values();

    $bwCatalogueTotal = (int) $makesCount + (int) $modelsCount + (int) $packagesCount;
    $bwStatusTotal = (int) $activeCount + (int) $inactiveCount;
    $bwModelsPerMake = $makesCount > 0 ? round($modelsCount / max(1, $makesCount), 1) : 0;
    $bwPackagesPerModel = $modelsCount > 0 ? round($packagesCount / $modelsCount, 1) : 0;
    $bwActiveShare = $bwStatusTotal > 0 ? (int) round(($activeCount / $bwStatusTotal) * 100) : 0;

    $bwBrandCount = ($makes instanceof \Illuminate\Support\Collection) ? $makes->count() : count((array) ($makes ?? []));

    $bwData = [
        'currency' => $bwCurrency,
        'palette' => ['#e31e25', '#123a56', '#ffb400', '#1c8f5a', '#3aa0ff', '#8e44ad', '#ff7043', '#00bcd4'],
        // Full names feed the tooltips, the 3-letter forms feed the category axes. Twelve "September"
        // ticks cannot fit a 430px panel without rotation, and rotation is what made them overlap.
        'months' => $bwMonths,
        'monthsShort' => array_map(fn ($m) => mb_substr((string) $m, 0, 3), $bwMonths),
        'entities' => [
            'labels' => ['Makes', 'Models', 'Packages'],
            'data' => [(int) $makesCount, (int) $modelsCount, (int) $packagesCount],
        ],
        'status' => [
            'labels' => ['Active', 'Inactive'],
            'data' => [(int) $activeCount, (int) $inactiveCount],
        ],
        'monthly' => [
            ['name' => 'Makes', 'data' => $bwMakesMonthly],
            ['name' => 'Models', 'data' => $bwModelsMonthly],
            ['name' => 'Packages', 'data' => $bwPackagesMonthly],
        ],
        'cumulative' => [
            ['name' => 'Makes', 'data' => $bwRunning($bwMakesMonthly)],
            ['name' => 'Models', 'data' => $bwRunning($bwModelsMonthly)],
            ['name' => 'Packages', 'data' => $bwRunning($bwPackagesMonthly)],
        ],
        'fuel' => $bwRealLabels($bwFuelRows),
        'category' => $bwCategoryChart,
        'country' => $bwRealLabels($bwCountryRows),
        'prices' => $bwPrices->values(),
        'scatter' => $bwScatter,
        'leadsTime' => [
            'labels' => $bwLeadMonths->pluck('label'),
            'data' => $bwLeadMonths->pluck('count'),
        ],
        'leadsStatus' => [
            'labels' => $bwLeadStatus->pluck('label'),
            'data' => $bwLeadStatus->pluck('count'),
        ],
    ];

    $bwHasMonthlyData = array_sum($bwMakesMonthly) + array_sum($bwModelsMonthly) + array_sum($bwPackagesMonthly) > 0;
@endphp

@section('OptionalCSS')
    <style>
        /* ------------------------------------------------------------------
           Dashboard shell. Local --dash-* aliases read the shared brand tokens
           from bwagen-admin.css so nothing here redefines the global palette.
           ------------------------------------------------------------------ */
        .bw-dash {
            --dash-line: var(--bw-line, #e6ecf2);
            --dash-ink: var(--bw-text, #22313f);
            --dash-muted: var(--bw-muted, #647586);
            --dash-navy: var(--bw-navy, #071b2b);
            --dash-navy2: var(--bw-navy-2, #123a56);
            --dash-red: var(--bw-red, #e31e25);
            --dash-amber: var(--bw-amber, #ffb400);
            --dash-gap: 20px;
            --dash-radius: 14px;
            --dash-shadow: 0 2px 10px rgba(15, 35, 55, .05);
            --dash-shadow-lg: 0 12px 26px rgba(15, 35, 55, .12);

            /* Multi-stop brand gradients + motion tokens (all transform/opacity driven) */
            --dash-grad-hero: linear-gradient(118deg, #071b2b 0%, #123a56 34%, #1c5580 58%, #123a56 78%, #071b2b 100%);
            --dash-grad-edge: linear-gradient(135deg, rgba(28, 85, 128, .30), rgba(230, 236, 242, .90) 46%, rgba(227, 30, 37, .26));
            --dash-grad-rule: linear-gradient(90deg, rgba(227, 30, 37, .42), rgba(255, 180, 0, .30) 32%, rgba(28, 85, 128, .18) 62%, rgba(230, 236, 242, 0));
            --dash-grad-wash: linear-gradient(180deg, #ffffff 0%, #fbfdff 60%, #f5f9fc 100%);
            --dash-ease: cubic-bezier(.22, .61, .36, 1);
            --dash-dur: .55s;
            max-width: 1500px;
            margin: 0 auto;
            padding-bottom: 8px;
            color: var(--dash-ink);
        }

        /* Tone ramps. Each tone keeps a solid fallback colour so text contrast never depends on
           background-clip support: the darkest stop stays above AA on white. */
        .bw-dash .bw-stat-red { --dash-tone: linear-gradient(135deg, #ff6a55 0%, #e31e25 42%, #a50d22 78%, #6f0617 100%); --dash-tone-ink: #c8102e; --dash-tone-sheen: rgba(227, 30, 37, .13); --dash-tone-glow: 0 14px 30px rgba(200, 16, 46, .18); --dash-tone-edge: linear-gradient(135deg, rgba(227, 30, 37, .38), rgba(230, 236, 242, .9) 52%, rgba(230, 236, 242, .9)); }
        .bw-dash .bw-stat-navy { --dash-tone: linear-gradient(135deg, #3a86c8 0%, #1c5580 40%, #123a56 72%, #071b2b 100%); --dash-tone-ink: #123a56; --dash-tone-sheen: rgba(28, 85, 128, .12); --dash-tone-glow: 0 14px 30px rgba(18, 58, 86, .18); --dash-tone-edge: linear-gradient(135deg, rgba(28, 85, 128, .34), rgba(230, 236, 242, .9) 52%, rgba(230, 236, 242, .9)); }
        .bw-dash .bw-stat-amber { --dash-tone: linear-gradient(135deg, #ffe08a 0%, #ffb400 38%, #f59e0b 66%, #b45309 100%); --dash-tone-ink: #a96400; --dash-tone-sheen: rgba(245, 158, 11, .16); --dash-tone-glow: 0 14px 30px rgba(245, 158, 11, .20); --dash-tone-edge: linear-gradient(135deg, rgba(245, 158, 11, .40), rgba(230, 236, 242, .9) 52%, rgba(230, 236, 242, .9)); }
        .bw-dash .bw-stat-green { --dash-tone: linear-gradient(135deg, #6fe0a4 0%, #2fb673 38%, #1c8f5a 70%, #0e5c39 100%); --dash-tone-ink: #16794a; --dash-tone-sheen: rgba(28, 143, 90, .13); --dash-tone-glow: 0 14px 30px rgba(28, 143, 90, .18); --dash-tone-edge: linear-gradient(135deg, rgba(28, 143, 90, .34), rgba(230, 236, 242, .9) 52%, rgba(230, 236, 242, .9)); }
        .bw-dash .bw-stat-sky { --dash-tone: linear-gradient(135deg, #9bd8ff 0%, #3aa0ff 40%, #1f7ad1 74%, #0d4f8f 100%); --dash-tone-ink: #1a63a8; --dash-tone-sheen: rgba(58, 160, 255, .14); --dash-tone-glow: 0 14px 30px rgba(31, 122, 209, .18); --dash-tone-edge: linear-gradient(135deg, rgba(58, 160, 255, .36), rgba(230, 236, 242, .9) 52%, rgba(230, 236, 242, .9)); }
        .bw-dash .bw-stat-purple { --dash-tone: linear-gradient(135deg, #c99ae8 0%, #8e44ad 42%, #6d2f96 74%, #45205f 100%); --dash-tone-ink: #6d2f96; --dash-tone-sheen: rgba(142, 68, 173, .13); --dash-tone-glow: 0 14px 30px rgba(110, 47, 150, .18); --dash-tone-edge: linear-gradient(135deg, rgba(142, 68, 173, .34), rgba(230, 236, 242, .9) 52%, rgba(230, 236, 242, .9)); }

        /* Header band */
        .bw-hero {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            background: var(--dash-grad-hero);
            border-radius: 18px;
            padding: 24px 26px;
            margin-bottom: var(--dash-gap);
            box-shadow: var(--dash-shadow-lg), inset 0 1px 0 rgba(255, 255, 255, .12);
            position: relative;
            overflow: hidden;
            isolation: isolate;
        }

        /* Slow gradient sheen sliding across the band. Transform + opacity only, so the paint stays
           on the compositor; the underlying gradient itself never changes. */
        .bw-hero::before {
            content: "";
            position: absolute;
            top: -55%;
            left: -35%;
            width: 62%;
            height: 210%;
            z-index: 0;
            background: linear-gradient(105deg, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, .10) 42%, rgba(255, 180, 0, .16) 55%, rgba(255, 255, 255, 0) 100%);
            transform: translate3d(0, 0, 0) rotate(8deg);
            opacity: 0;
            pointer-events: none;
            animation: bwHeroSheen 16s var(--dash-ease) 1.1s infinite;
            will-change: transform, opacity;
        }

        @keyframes bwHeroSheen {
            0% { transform: translate3d(-40%, 0, 0) rotate(8deg); opacity: 0; }
            12% { opacity: 1; }
            55% { opacity: 1; }
            70%, 100% { transform: translate3d(280%, 0, 0) rotate(8deg); opacity: 0; }
        }

        .bw-hero::after {
            content: "";
            position: absolute;
            right: -58px;
            top: -118px;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: radial-gradient(circle at 45% 45%, rgba(255, 180, 0, .34) 0%, rgba(227, 30, 37, .18) 42%, rgba(255, 180, 0, 0) 72%);
            pointer-events: none;
            animation: bwOrbGlow 9s ease-in-out infinite alternate;
        }

        @keyframes bwOrbGlow {
            from { transform: scale(1); opacity: .85; }
            to { transform: scale(1.16); opacity: 1; }
        }

        .bw-hero-main { position: relative; z-index: 1; min-width: 250px; }

        .bw-crumbs {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .78);
            margin-bottom: 10px;
        }

        .bw-crumbs a { color: rgba(255, 255, 255, .92); text-decoration: none; }
        .bw-crumbs a:hover, .bw-crumbs a:focus-visible { color: #ffcc55; }

        .bw-hero .breadcrumb-title { color: #fff; font-size: 34px; }

        .bw-hero-sub { margin: 6px 0 0; color: rgba(255, 255, 255, .88); font-size: 15px; }

        .bw-hero-meta { margin: 10px 0 0; font-size: 12.5px; color: rgba(255, 255, 255, .78); }
        .bw-hero-meta i { margin-right: 6px; color: var(--dash-amber); }

        .bw-hero-actions { position: relative; z-index: 1; display: flex; flex-wrap: wrap; gap: 10px; }

        .bw-hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(255, 255, 255, .20) 0%, rgba(255, 255, 255, .07) 46%, rgba(255, 255, 255, .13) 100%);
            border: 1px solid rgba(255, 255, 255, .26);
            color: #fff;
            border-radius: 10px;
            padding: 9px 14px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .18);
            transition: transform .2s var(--dash-ease), box-shadow .2s var(--dash-ease), border-color .2s ease, color .2s ease;
        }

        /* Hover shine: one translate sweep per interaction, no repaint of the gradient itself. */
        .bw-hero-btn::after {
            content: "";
            position: absolute;
            top: -60%;
            left: 0;
            width: 45%;
            height: 220%;
            background: linear-gradient(100deg, rgba(255, 255, 255, 0), rgba(255, 255, 255, .45), rgba(255, 255, 255, 0));
            transform: translate3d(-220%, 0, 0) skewX(-14deg);
            opacity: 0;
            pointer-events: none;
        }

        .bw-hero-btn:hover, .bw-hero-btn:focus-visible {
            /* Every stop keeps white label text at >=4.5:1. */
            background: linear-gradient(135deg, #e31e25 0%, #c8102e 52%, #8f0a20 100%);
            border-color: rgba(255, 255, 255, .34);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(200, 16, 46, .34), inset 0 1px 0 rgba(255, 255, 255, .26);
            text-decoration: none;
        }

        .bw-hero-btn:hover::after, .bw-hero-btn:focus-visible::after {
            animation: bwSheen .72s var(--dash-ease);
        }

        .bw-hero-btn:active { transform: translateY(0); }

        @keyframes bwSheen {
            0% { transform: translate3d(-220%, 0, 0) skewX(-14deg); opacity: 0; }
            18% { opacity: 1; }
            100% { transform: translate3d(320%, 0, 0) skewX(-14deg); opacity: 0; }
        }

        .bw-hero-btn-amber:hover, .bw-hero-btn-amber:focus-visible {
            background: linear-gradient(135deg, #ffe08a 0%, #ffb400 46%, #f59e0b 100%);
            border-color: rgba(255, 224, 138, .6);
            color: #071b2b;
            box-shadow: 0 10px 22px rgba(245, 158, 11, .30), inset 0 1px 0 rgba(255, 255, 255, .4);
        }

        .bw-hero-btn-amber::after {
            background: linear-gradient(100deg, rgba(255, 255, 255, 0), rgba(255, 255, 255, .6), rgba(255, 255, 255, 0));
        }

        /* Section heading */
        .bw-section {
            display: flex;
            align-items: baseline;
            gap: 12px;
            margin: 26px 0 14px;
        }

        .bw-section h2 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: .6px;
            text-transform: uppercase;
            color: var(--dash-navy);
            margin: 0;
            position: relative;
            padding-bottom: 4px;
        }

        .bw-section h2::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            height: 2px;
            width: 100%;
            border-radius: 2px;
            background: linear-gradient(90deg, var(--dash-red) 0%, #ff7a4d 34%, var(--dash-amber) 58%, rgba(28, 85, 128, .25) 100%);
            transform-origin: left center;
            animation: bwRuleGrow .7s var(--dash-ease) both;
            animation-delay: var(--dash-delay, 0ms);
        }

        /* Section copy sits on the grey page background, so it uses a slightly darker muted tone
           than the same text on a white card (keeps 13px labels above 4.5:1). */
        .bw-section p { margin: 0; font-size: 13px; color: #55677a; }

        .bw-section::after {
            content: "";
            flex: 1 1 auto;
            height: 1px;
            background: var(--dash-grad-rule);
        }

        /* Stat cards */
        .bw-stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(228px, 1fr));
            gap: var(--dash-gap);
        }

        .bw-stat {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            position: relative;
            overflow: hidden;
            /* Gradient border: a tone-tinted ramp painted only in the 1px rim, on top of a soft
               vertical wash so the card body reads as layered rather than flat white. */
            border: 1px solid transparent;
            border-radius: var(--dash-radius);
            background:
                linear-gradient(180deg, #ffffff 0%, #fbfdff 62%, #f6fafc 100%) padding-box,
                var(--dash-tone-edge, var(--dash-grad-edge)) border-box;
            box-shadow: var(--dash-shadow);
            padding: 20px;
            text-decoration: none;
            transition: transform .24s var(--dash-ease), box-shadow .24s var(--dash-ease);
        }

        /* Tone accent rail that draws in with the card, then brightens on hover. */
        .bw-stat::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--dash-tone, var(--bw-red-gradient));
            transform: scaleX(0);
            transform-origin: left center;
            opacity: .95;
            animation: bwRuleGrow .8s var(--dash-ease) both;
            animation-delay: calc(var(--dash-delay, 0ms) + 120ms);
            transition: filter .24s ease;
        }

        .bw-stat::after {
            content: "";
            position: absolute;
            top: -60%;
            left: 0;
            width: 40%;
            height: 220%;
            background: linear-gradient(100deg, rgba(255, 255, 255, 0), var(--dash-tone-sheen, rgba(28, 85, 128, .12)), rgba(255, 255, 255, 0));
            transform: translate3d(-240%, 0, 0) skewX(-14deg);
            opacity: 0;
            pointer-events: none;
        }

        a.bw-stat:hover, a.bw-stat:focus-visible {
            transform: translateY(-4px);
            box-shadow: var(--dash-tone-glow, var(--dash-shadow-lg)), 0 2px 8px rgba(15, 35, 55, .06);
            text-decoration: none;
        }

        a.bw-stat:hover::before, a.bw-stat:focus-visible::before { filter: saturate(1.25) brightness(1.1); }
        a.bw-stat:hover::after, a.bw-stat:focus-visible::after { animation: bwSheen .8s var(--dash-ease); }
        a.bw-stat:hover .bw-stat-icon, a.bw-stat:focus-visible .bw-stat-icon { transform: translateY(-1px) scale(1.06); }

        @keyframes bwRuleGrow {
            from { transform: scaleX(0); }
            to { transform: scaleX(1); }
        }

        .bw-stat-icon {
            width: 52px;
            height: 52px;
            flex: 0 0 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            color: #fff;
            background: var(--dash-tone, linear-gradient(135deg, #1c5580, #071b2b));
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .34), 0 8px 18px rgba(15, 35, 55, .18);
            transition: transform .24s var(--dash-ease);
        }

        /* The icon carries the tone ramp; the sheen ring on hover is the only extra layer. */
        .bw-stat-red .bw-stat-icon { box-shadow: inset 0 1px 0 rgba(255, 255, 255, .34), 0 8px 18px rgba(200, 16, 46, .26); }
        .bw-stat-navy .bw-stat-icon { box-shadow: inset 0 1px 0 rgba(255, 255, 255, .30), 0 8px 18px rgba(7, 27, 43, .24); }
        .bw-stat-amber .bw-stat-icon { box-shadow: inset 0 1px 0 rgba(255, 255, 255, .45), 0 8px 18px rgba(245, 158, 11, .26); }
        .bw-stat-green .bw-stat-icon { box-shadow: inset 0 1px 0 rgba(255, 255, 255, .34), 0 8px 18px rgba(28, 143, 90, .24); }
        .bw-stat-sky .bw-stat-icon { box-shadow: inset 0 1px 0 rgba(255, 255, 255, .38), 0 8px 18px rgba(58, 160, 255, .24); }
        .bw-stat-purple .bw-stat-icon { box-shadow: inset 0 1px 0 rgba(255, 255, 255, .34), 0 8px 18px rgba(142, 68, 173, .24); }

        .bw-stat-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: var(--dash-muted);
        }

        .bw-stat-value {
            display: block;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 38px;
            font-weight: 700;
            line-height: 1.05;
            color: var(--dash-navy);
            margin-top: 2px;
        }

        .bw-stat-red .bw-stat-value { color: #c8102e; }
        .bw-stat-amber .bw-stat-value { color: #a96400; }
        .bw-stat-green .bw-stat-value { color: #16794a; }
        .bw-stat-sky .bw-stat-value { color: #1a63a8; }
        .bw-stat-purple .bw-stat-value { color: #6d2f96; }

        /* Count-up holder. The sizer is the real (server-rendered) value and reserves the width; the
           live layer is an absolutely positioned overlay, so ticking numbers cannot reflow the card. */
        .bw-count { position: relative; display: inline-block; }
        .bw-count-sizer { opacity: 0; }
        .bw-count-live {
            position: absolute;
            inset: 0 auto auto 0;
            white-space: nowrap;
            background: linear-gradient(135deg, #1c5580 0%, #123a56 46%, #071b2b 100%);
            -webkit-background-clip: text;
            background-clip: text;
            /* Solid colour first as the no-support fallback, then the text-fill trick reveals the ramp.
               Every ramp stop stays above AA for a 38px bold numeral. */
            color: var(--dash-navy);
            -webkit-text-fill-color: transparent;
        }

        .bw-stat-red .bw-count-live { background-image: linear-gradient(135deg, #e31e25 0%, #c8102e 46%, #8f0a20 100%); }
        .bw-stat-amber .bw-count-live { background-image: linear-gradient(135deg, #b46f00 0%, #8a4f00 58%, #6b3d05 100%); }
        .bw-stat-green .bw-count-live { background-image: linear-gradient(135deg, #1c8f5a 0%, #16794a 52%, #0e5c39 100%); }
        .bw-stat-sky .bw-count-live { background-image: linear-gradient(135deg, #1f7ad1 0%, #1a63a8 54%, #0d4f8f 100%); }
        .bw-stat-purple .bw-count-live { background-image: linear-gradient(135deg, #8e44ad 0%, #6d2f96 54%, #45205f 100%); }
        .bw-stat-navy .bw-count-live { background-image: linear-gradient(135deg, #1c5580 0%, #123a56 48%, #071b2b 100%); }

        .bw-stat-note { display: block; margin-top: 4px; font-size: 12.5px; color: var(--dash-muted); }

        /* Panels */
        .bw-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 430px), 1fr));
            gap: var(--dash-gap);
        }

        .bw-panel {
            position: relative;
            border: 1px solid transparent;
            border-radius: var(--dash-radius);
            background:
                linear-gradient(180deg, #ffffff 0%, #fdfeff 58%, #f9fbfd 100%) padding-box,
                var(--dash-grad-edge) border-box;
            box-shadow: var(--dash-shadow);
            margin-bottom: var(--dash-gap);
            overflow: hidden;
            transition: box-shadow .24s var(--dash-ease), transform .24s var(--dash-ease);
        }

        .bw-panel::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--dash-red) 0%, #ff8a3d 22%, var(--dash-amber) 40%, #1c5580 72%, rgba(28, 85, 128, 0) 100%);
            transform-origin: left center;
            animation: bwRuleGrow .95s var(--dash-ease) both;
            animation-delay: calc(var(--dash-delay, 0ms) + 140ms);
        }

        .bw-panel:hover {
            box-shadow: 0 10px 26px rgba(15, 35, 55, .10);
            transform: translateY(-2px);
        }

        .bw-panel-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 20px 12px;
            border-bottom: 1px solid var(--dash-line);
            background: linear-gradient(180deg, rgba(28, 85, 128, .06) 0%, rgba(255, 255, 255, 0) 100%);
        }

        .bw-panel-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16.5px;
            font-weight: 600;
            color: var(--dash-navy);
            margin: 0;
        }

        .bw-panel-title i { flex: 0 0 auto; }

        .bw-panel-hint { margin: 4px 0 0; font-size: 12.5px; color: var(--dash-muted); }

        .bw-panel-body { padding: 16px 18px 18px; }

        .bw-pill {
            display: inline-block;
            background: linear-gradient(135deg, rgba(28, 85, 128, .16) 0%, rgba(18, 58, 86, .07) 55%, rgba(255, 180, 0, .10) 100%);
            border: 1px solid rgba(18, 58, 86, .12);
            color: var(--dash-navy2);
            border-radius: 20px;
            padding: 4px 11px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            text-decoration: none;
            transition: transform .18s var(--dash-ease), box-shadow .18s var(--dash-ease), color .18s ease, background .18s ease;
        }

        a.bw-pill:hover {
            background: linear-gradient(135deg, #e31e25 0%, #c8102e 55%, #8f0a20 100%);
            border-color: rgba(200, 16, 46, .35);
            color: #fff;
            text-decoration: none;
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(200, 16, 46, .26);
        }

        .bw-pill-red { background: linear-gradient(135deg, rgba(227, 30, 37, .18) 0%, rgba(200, 16, 46, .08) 100%); border-color: rgba(227, 30, 37, .18); color: #c8102e; }
        .bw-pill-green { background: linear-gradient(135deg, rgba(47, 182, 115, .20) 0%, rgba(14, 92, 57, .08) 100%); border-color: rgba(28, 143, 90, .18); color: #16794a; }
        .bw-pill-amber { background: linear-gradient(135deg, rgba(255, 180, 0, .30) 0%, rgba(245, 158, 11, .12) 100%); border-color: rgba(245, 158, 11, .24); color: #8a4f00; }

        .bw-footnote {
            margin: 0;
            padding: 10px 20px 14px;
            border-top: 1px dashed var(--dash-line);
            font-size: 12.5px;
            color: var(--dash-muted);
        }

        .bw-footnote i { margin-right: 6px; }

        .bw-chart { min-height: 220px; }

        .bw-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-align: center;
            min-height: 220px;
            padding: 20px;
            color: var(--dash-muted);
            background: repeating-linear-gradient(135deg, #fbfcfe, #fbfcfe 12px, #f6f9fb 12px, #f6f9fb 24px);
            border: 1px dashed var(--dash-line);
            border-radius: 12px;
        }

        .bw-empty i { font-size: 26px; color: #b7c4d0; }
        .bw-empty strong { color: var(--dash-navy); font-weight: 600; font-size: 15px; }
        .bw-empty span { font-size: 13px; max-width: 440px; }

        /* Brand strip */
        .bw-brand-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(128px, 1fr));
            gap: 12px;
        }

        .bw-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 10px;
            position: relative;
            overflow: hidden;
            border: 1px solid transparent;
            border-radius: 12px;
            background:
                linear-gradient(180deg, #ffffff 0%, #fafcfe 70%, #f5f9fb 100%) padding-box,
                linear-gradient(135deg, rgba(28, 85, 128, .22), rgba(230, 236, 242, .9) 52%, rgba(230, 236, 242, .9)) border-box;
            text-decoration: none;
            transition: transform .2s var(--dash-ease), box-shadow .2s var(--dash-ease), background .2s ease;
        }

        .bw-brand::after {
            content: "";
            position: absolute;
            top: -60%;
            left: 0;
            width: 42%;
            height: 220%;
            background: linear-gradient(100deg, rgba(255, 255, 255, 0), rgba(227, 30, 37, .14), rgba(255, 255, 255, 0));
            transform: translate3d(-240%, 0, 0) skewX(-14deg);
            opacity: 0;
            pointer-events: none;
        }

        .bw-brand:hover, .bw-brand:focus-visible {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(15, 35, 55, .14);
            text-decoration: none;
            background:
                linear-gradient(180deg, #ffffff 0%, #fdf7f7 60%, #fbeef0 100%) padding-box,
                linear-gradient(135deg, #e31e25, #ff8a3d 45%, var(--dash-amber) 70%, #1c5580) border-box;
        }

        .bw-brand:hover::after, .bw-brand:focus-visible::after { animation: bwSheen .8s var(--dash-ease); }
        .bw-brand:hover img, .bw-brand:focus-visible img { transform: scale(1.06); }

        .bw-brand img { height: 58px; max-width: 100%; object-fit: contain; transition: transform .24s var(--dash-ease); }

        .bw-brand-initials {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 32% 26%, rgba(255, 255, 255, .85), rgba(255, 255, 255, 0) 58%), linear-gradient(135deg, rgba(28, 85, 128, .20), rgba(18, 58, 86, .08) 62%, rgba(227, 30, 37, .10));
            color: #123a56;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .bw-brand-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--dash-navy);
            text-align: center;
            line-height: 1.2;
            word-break: break-word;
        }

        /* Tables */
        .bw-scroll { overflow-x: auto; }

        .bw-table {
            width: 100%;
            margin: 0;
            font-size: 14px;
            border-collapse: collapse;
        }

        .bw-table caption {
            caption-side: top;
            text-align: left;
            padding: 0 0 10px;
            font-size: 12.5px;
            color: var(--dash-muted);
        }

        .bw-table th, .bw-table td {
            padding: 10px 12px;
            border-bottom: 1px solid var(--dash-line);
            text-align: left;
            vertical-align: middle;
        }

        .bw-table thead th {
            font-size: 11.5px;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            color: #35485c;
            font-weight: 600;
            background: linear-gradient(180deg, rgba(28, 85, 128, .12) 0%, rgba(247, 250, 252, 1) 100%);
        }

        .bw-table tbody tr { transition: background-color .16s ease; }

        .bw-table tbody tr:hover {
            background: linear-gradient(90deg, rgba(28, 85, 128, .10) 0%, rgba(227, 30, 37, .05) 52%, rgba(255, 255, 255, 0) 100%);
        }

        .bw-table tbody tr:last-child td { border-bottom: 0; }

        .bw-num {
            text-align: right;
            font-variant-numeric: tabular-nums;
            font-weight: 600;
            color: var(--dash-navy);
            white-space: nowrap;
        }

        .bw-share { min-width: 130px; width: 30%; }

        .bw-share-track {
            background: linear-gradient(180deg, #eaeff5, #f3f6f9);
            border-radius: 20px;
            height: 8px;
            overflow: hidden;
        }

        .bw-share-bar {
            height: 8px;
            border-radius: 20px;
            background: linear-gradient(90deg, #071b2b 0%, #1c5580 34%, #e31e25 78%, #ff8a3d 100%);
            box-shadow: 0 0 10px rgba(200, 16, 46, .18);
            transform-origin: left center;
            animation: bwRuleGrow 1s var(--dash-ease) backwards;
            animation-delay: calc(var(--dash-delay, 0ms) + 260ms);
        }

        /* Chart polish, scoped to the dashboard */
        .bw-dash .apexcharts-tooltip {
            background: var(--dash-navy) !important;
            border-color: var(--dash-navy) !important;
            color: #fff !important;
            font-weight: 600;
        }

        .bw-dash .apexcharts-tooltip .apexcharts-tooltip-title {
            background: rgba(255, 255, 255, .1) !important;
            border-color: rgba(255, 255, 255, .16) !important;
            color: #fff !important;
        }

        .bw-dash .apexcharts-xaxistooltip,
        .bw-dash .apexcharts-yaxistooltip {
            background: var(--dash-navy) !important;
            border-color: var(--dash-navy) !important;
            color: #fff !important;
        }

        .bw-dash .apexcharts-xaxistooltip-bottom::before { border-bottom-color: var(--dash-navy) !important; }
        .bw-dash .apexcharts-legend-text { color: var(--dash-muted) !important; }
        .bw-dash .apexcharts-menu { border-color: var(--dash-line) !important; }
        .bw-dash .apexcharts-yaxis-title, .bw-dash .apexcharts-xaxis-title { fill: var(--dash-muted) !important; }

        /* Icon accents */
        .bw-ico-red { color: #e31e25; }
        .bw-ico-navy { color: #1c5580; }
        .bw-ico-amber { color: #f59e0b; }
        .bw-ico-green { color: #1c8f5a; }
        .bw-ico-sky { color: #3aa0ff; }
        .bw-ico-purple { color: #8e44ad; }
        .bw-ico-orange { color: #ff7043; }
        .bw-ico-teal { color: #00bcd4; }

        /* ------------------------------------------------ Entrance motion
           Opacity + translate only (compositor-friendly, no layout thrash). Elements carry a
           per-item --dash-delay so a group rises in a short stagger. fill-mode stays "backwards"
           on purpose: once the animation ends the element's own transform (hover lift) wins again.
        ------------------------------------------------------------ */
        @keyframes bwRise {
            from { opacity: 0; transform: translate3d(0, 18px, 0); }
            to { opacity: 1; transform: translate3d(0, 0, 0); }
        }

        @keyframes bwFade {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .bw-reveal {
            animation: bwRise var(--dash-dur, .55s) var(--dash-ease, ease-out) backwards;
            animation-delay: var(--dash-delay, 0ms);
        }

        .bw-reveal-soft {
            animation: bwFade .6s ease backwards;
            animation-delay: var(--dash-delay, 0ms);
        }

        /* Load-order cascade: the header first, then cards, then each panel column in turn. */
        .bw-section { --dash-delay: 120ms; }
        .bw-panel { --dash-delay: 200ms; }
        .bw-grid > .bw-panel:nth-child(2) { --dash-delay: 320ms; }
        .bw-grid > .bw-panel:nth-child(3) { --dash-delay: 430ms; }

        @media (max-width: 767.98px) {
            .bw-hero { padding: 20px; border-radius: 14px; }
            .bw-hero .breadcrumb-title { font-size: 27px; }
            .bw-hero-actions { width: 100%; }
            .bw-hero-btn { flex: 1 1 auto; justify-content: center; }
            .bw-stat-value { font-size: 32px; }
            .bw-panel-body { padding: 12px 10px 14px; }
            .bw-section { flex-wrap: wrap; }
            .bw-section p { flex: 1 1 100%; }
        }

        @media (max-width: 480px) {
            .bw-dash { --dash-gap: 14px; }
            .bw-stat { padding: 16px; gap: 12px; }
            .bw-stat-icon { width: 44px; height: 44px; flex: 0 0 44px; font-size: 18px; }
            .bw-stat-value { font-size: 28px; }
            .bw-brand-grid { grid-template-columns: repeat(auto-fill, minmax(104px, 1fr)); }
            .bw-brand img, .bw-brand-initials { height: 46px; }
            .bw-brand-initials { width: 46px; font-size: 18px; }
        }

        /* ------------------------------------------------ Reduced motion
           Everything that moves is switched off: reveals resolve to their final state, the gradient
           rails are drawn at full width, and the hover sheens are removed. Colours and gradients
           stay exactly as designed — only motion is dropped. The count-up and ApexCharts animations
           are disabled from JS against the same media query.
        ------------------------------------------------------------ */
        @media (prefers-reduced-motion: reduce) {
            .bw-dash *,
            .bw-dash *::before,
            .bw-dash *::after {
                animation: none !important;
                transition: none !important;
            }

            .bw-reveal,
            .bw-reveal-soft {
                opacity: 1 !important;
                transform: none !important;
            }

            .bw-stat::before { transform: scaleX(1) !important; }

            .bw-hero-btn::after,
            .bw-stat::after,
            .bw-brand::after { display: none !important; }

            .bw-hero-btn:hover,
            .bw-hero-btn:focus-visible,
            .bw-panel:hover,
            .bw-brand:hover,
            .bw-brand:focus-visible,
            a.bw-stat:hover,
            a.bw-stat:focus-visible,
            a.bw-pill:hover,
            .bw-brand:hover img,
            .bw-stat:hover .bw-stat-icon {
                transform: none !important;
            }
        }

        /* Printing must never catch an element mid-reveal, and the count-up overlay is redundant
           on paper — show the real (sizer) number instead. */
        @media print {
            .bw-dash *,
            .bw-dash *::before,
            .bw-dash *::after {
                animation: none !important;
                transition: none !important;
                opacity: 1 !important;
                transform: none !important;
            }

            .bw-dash .bw-count-live { display: none !important; }
        }
    </style>
@endsection

@section('content')
    <div class="bw-dash">
        {{-- ----------------------------------------------------------- Header --}}
        <header class="bw-hero bw-reveal">
            <div class="bw-hero-main">
                <nav class="bw-crumbs" aria-label="Breadcrumb">
                    <a href="{{ route('site.home') }}" target="_blank" rel="noopener noreferrer">Home</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">Dashboard</span>
                </nav>
                <h1 class="breadcrumb-title">Dashboard</h1>
                <p class="bw-hero-sub">
                    @php $bwRoleLabel = ucwords(str_replace('-', ' ', $bwRole)); @endphp
                    Welcome back, {{ $bwUser->name ?? 'there' }}
                    {{-- The account name and the role are the same string for the seeded admin. --}}
                    @if ($bwRoleLabel && strcasecmp($bwRoleLabel, (string) ($bwUser->name ?? '')) !== 0)
                        <span aria-hidden="true">&middot;</span> {{ $bwRoleLabel }}
                    @endif
                </p>
                <p class="bw-hero-meta">
                    <i class="far fa-clock" aria-hidden="true"></i>Figures are live from the database &middot; loaded {{ now()->format('j M Y, H:i') }}
                </p>
            </div>

            <div class="bw-hero-actions">
                @can('stock-list')
                    <a class="bw-hero-btn" href="{{ url('stock') }}"><i class="fas fa-car" aria-hidden="true"></i>Stock</a>
                @endcan
                @can('lead-list')
                    <a class="bw-hero-btn" href="{{ url('lead') }}"><i class="fas fa-bullseye" aria-hidden="true"></i>Leads</a>
                @endcan
                @can('contact-list')
                    <a class="bw-hero-btn" href="{{ url('contact') }}"><i class="far fa-envelope-open" aria-hidden="true"></i>Enquiries</a>
                @endcan
                @can('blog-list')
                    <a class="bw-hero-btn" href="{{ url('blog') }}"><i class="fas fa-newspaper" aria-hidden="true"></i>Blog</a>
                @endcan
                @if ($bwIsAdminRole)
                    @can('stock-edit')
                        <a class="bw-hero-btn bw-hero-btn-amber" href="{{ url('/admin/import-rates') }}">
                            <i class="fas fa-percent" aria-hidden="true"></i>Import Rates
                        </a>
                    @endcan
                @endif
                <a class="bw-hero-btn" href="{{ route('visitor_dashboard') }}"><i class="fas fa-users" aria-hidden="true"></i>Visitors</a>
            </div>
        </header>

        {{-- -------------------------------------------------------- Key numbers --}}
        <div class="bw-stat-grid">
            @php
                $bwStats = [
                    [
                        'tone' => 'bw-stat-red',
                        'icon' => 'fas fa-car-side',
                        'label' => 'Makes',
                        'value' => number_format($makesCount),
                        'raw' => (int) $makesCount,
                        'note' => '≈ ' . $bwModelsPerMake . ' models each',
                        'url' => 'make',
                        'ability' => 'make-list',
                    ],
                    [
                        'tone' => 'bw-stat-navy',
                        'icon' => 'fas fa-layer-group',
                        'label' => 'Models',
                        'value' => number_format($modelsCount),
                        'raw' => (int) $modelsCount,
                        'note' => '≈ ' . $bwPackagesPerModel . ' packages each',
                        'url' => 'model',
                        'ability' => 'model-list',
                    ],
                    [
                        'tone' => 'bw-stat-amber',
                        'icon' => 'fas fa-box-open',
                        'label' => 'Packages',
                        'value' => number_format($packagesCount),
                        'raw' => (int) $packagesCount,
                        'note' => 'spread over ' . number_format($makesCount) . ' makes',
                        'url' => 'package',
                        'ability' => 'package-list',
                    ],
                    [
                        'tone' => 'bw-stat-sky',
                        'icon' => 'fas fa-ship',
                        'label' => 'Vehicles Listed',
                        'value' => number_format($bwStockTotal),
                        'raw' => (int) $bwStockTotal,
                        'note' => $bwMedianPrice !== null
                            ? 'median ' . $bwCompactMoney($bwMedianPrice)
                            : 'no priced stock records',
                        'url' => 'stock',
                        'ability' => 'stock-list',
                    ],
                    [
                        'tone' => 'bw-stat-purple',
                        'icon' => 'fas fa-bullseye',
                        'label' => 'Leads',
                        'value' => number_format($bwLeadTotal),
                        'raw' => (int) $bwLeadTotal,
                        'note' => $bwLeadTop ? 'top destination: ' . $bwLeadTop : 'no leads recorded yet',
                        'url' => 'lead',
                        'ability' => 'lead-list',
                    ],
                    [
                        'tone' => 'bw-stat-green',
                        'icon' => 'fas fa-check-double',
                        'label' => 'Active Catalogue Items',
                        'value' => number_format($activeCount),
                        'raw' => (int) $activeCount,
                        'note' => $bwActiveShare . '% of ' . number_format($bwStatusTotal) . ' makes, models & packages · '
                            . number_format($inactiveCount) . ' inactive',
                        'url' => null,
                        'ability' => null,
                    ],
                ];
            @endphp

            @foreach ($bwStats as $stat)
                @php
                    $statHref = $stat['url'] && $stat['ability'] && \Illuminate\Support\Facades\Gate::check($stat['ability'])
                        ? url($stat['url'])
                        : null;
                    $statDelay = 120 + $loop->index * 80;
                @endphp

                @if ($statHref)
                    <a class="bw-stat {{ $stat['tone'] }} bw-reveal" href="{{ $statHref }}" style="--dash-delay: {{ $statDelay }}ms">
                @else
                    <div class="bw-stat {{ $stat['tone'] }} bw-reveal" style="--dash-delay: {{ $statDelay }}ms">
                @endif
                        <span class="bw-stat-icon"><i class="{{ $stat['icon'] }}" aria-hidden="true"></i></span>
                        <span>
                            <span class="bw-stat-label">{{ $stat['label'] }}</span>
                            <span class="bw-stat-value">
                                {{-- Sizer keeps the final width reserved; the live layer is what the count-up ticks. --}}
                                <span class="bw-count" data-count="{{ $stat['raw'] }}">
                                    <span class="bw-count-sizer">{{ $stat['value'] }}</span>
                                    <span class="bw-count-live" aria-hidden="true">{{ $stat['value'] }}</span>
                                </span>
                            </span>
                            <span class="bw-stat-note">{{ $stat['note'] }}</span>
                        </span>
                @if ($statHref)
                    </a>
                @else
                    </div>
                @endif
            @endforeach
        </div>

        {{-- ------------------------------------------------------------- Brands --}}
        <div class="bw-section bw-reveal-soft">
            <h2>Browse by Brand</h2>
            <p>{{ number_format($makesCount) }} {{ $makesCount === 1 ? 'make' : 'makes' }} in the catalogue</p>
        </div>

        <section class="bw-panel bw-reveal">
            <div class="bw-panel-head">
                <div>
                    <h3 class="bw-panel-title"><i class="fas fa-car bw-ico-red" aria-hidden="true"></i>Manufacturer Logos</h3>
                    <p class="bw-panel-hint">Each tile opens the make record in a new tab.</p>
                </div>
                <span class="bw-pill">{{ number_format($bwBrandCount) }} tiles</span>
            </div>
            <div class="bw-panel-body">
                @if ($bwBrandCount > 0)
                    <div class="bw-brand-grid">
                        @foreach ($makes as $make)
                            <a class="bw-brand bw-reveal" style="--dash-delay: {{ min(520, 140 + $loop->index * 30) }}ms" href="{{ url('make/show/' . $make->id) }}" target="_blank" rel="noopener noreferrer">
                                @if (! empty($make->logo) && file_exists(public_path('uploads/make/images/' . $make->logo)))
                                    <img src="{{ asset('uploads/make/images/' . $make->logo) }}" alt="{{ $make->name }} logo" loading="lazy">
                                @else
                                    <span class="bw-brand-initials" aria-hidden="true">{{ mb_strtoupper(mb_substr((string) $make->name, 0, 2)) }}</span>
                                @endif
                                <span class="bw-brand-name">{{ $make->name }}</span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="bw-empty">
                        <i class="fas fa-car" aria-hidden="true"></i>
                        <strong>No makes yet</strong>
                        <span>Add manufacturers under Listings &rarr; Make Listing to populate this strip.</span>
                    </div>
                @endif
            </div>
        </section>

        {{-- --------------------------------------------------------- Catalogue --}}
        <div class="bw-section bw-reveal-soft">
            <h2>Catalogue</h2>
            <p>Makes, models and packages at a glance</p>
        </div>

        <div class="bw-grid">
            <section class="bw-panel bw-reveal">
                <div class="bw-panel-head">
                    <div>
                        <h3 class="bw-panel-title"><i class="fas fa-chart-bar bw-ico-red" aria-hidden="true"></i>Catalogue Overview</h3>
                        <p class="bw-panel-hint">Makes, models and packages on record.</p>
                    </div>
                    <span class="bw-pill">{{ number_format($bwCatalogueTotal) }} total</span>
                </div>
                <div class="bw-panel-body"><div id="barChart" class="bw-chart"></div></div>
            </section>

            <section class="bw-panel bw-reveal">
                <div class="bw-panel-head">
                    <div>
                        <h3 class="bw-panel-title"><i class="fas fa-check-double bw-ico-green" aria-hidden="true"></i>Catalogue Status</h3>
                        <p class="bw-panel-hint">Active vs inactive across makes, models and packages.</p>
                    </div>
                    <span class="bw-pill {{ $inactiveCount > 0 ? 'bw-pill-amber' : 'bw-pill-green' }}">{{ $bwActiveShare }}% active</span>
                </div>
                <div class="bw-panel-body"><div id="pieChart" class="bw-chart"></div></div>
            </section>
        </div>

        <div class="bw-grid">
            <section class="bw-panel bw-reveal">
                <div class="bw-panel-head">
                    <div>
                        <h3 class="bw-panel-title"><i class="fas fa-chart-line bw-ico-sky" aria-hidden="true"></i>New Catalogue Records</h3>
                        <p class="bw-panel-hint">Makes, models and packages created in each calendar month, across all years.</p>
                    </div>
                </div>
                <div class="bw-panel-body">
                    @if ($bwHasMonthlyData)
                        <div id="lineChart" class="bw-chart"></div>
                    @else
                        <div class="bw-empty">
                            <i class="fas fa-chart-line" aria-hidden="true"></i>
                            <strong>Nothing created yet</strong>
                            <span>Monthly counts appear once makes, models or packages exist.</span>
                        </div>
                    @endif
                </div>
            </section>

            <section class="bw-panel bw-reveal">
                <div class="bw-panel-head">
                    <div>
                        <h3 class="bw-panel-title"><i class="fas fa-chart-area bw-ico-amber" aria-hidden="true"></i>Cumulative Catalogue Growth</h3>
                        <p class="bw-panel-hint">Running total of makes, models and packages through the calendar year.</p>
                    </div>
                </div>
                <div class="bw-panel-body">
                    @if ($bwHasMonthlyData)
                        <div id="areaChart" class="bw-chart"></div>
                    @else
                        <div class="bw-empty">
                            <i class="fas fa-chart-area" aria-hidden="true"></i>
                            <strong>No growth to plot</strong>
                            <span>This builds up from the monthly creation counts shown beside it.</span>
                        </div>
                    @endif
                </div>
                @if ($bwHasMonthlyData)
                    <p class="bw-footnote">
                        <i class="far fa-info-circle bw-ico-navy" aria-hidden="true"></i>
                        Created on {{ $bwGrowthBatches['makes'] }} distinct {{ $bwGrowthBatches['makes'] === 1 ? 'day' : 'days' }}
                        for makes, {{ $bwGrowthBatches['models'] }} for models and {{ $bwGrowthBatches['packages'] }} for packages &mdash;
                        the monthly charts spread those dates across the calendar year.
                    </p>
                @endif
            </section>
        </div>

        {{-- -------------------------------------------------------- Inventory --}}
        <div class="bw-section bw-reveal-soft">
            <h2>Inventory</h2>
            <p>{{ number_format($bwStockTotal) }} stock {{ $bwStockTotal === 1 ? 'record' : 'records' }}</p>
        </div>

        <div class="bw-grid">
            <section class="bw-panel bw-reveal">
                <div class="bw-panel-head">
                    <div>
                        <h3 class="bw-panel-title"><i class="fas fa-gas-pump bw-ico-teal" aria-hidden="true"></i>Stock by Fuel Type</h3>
                        <p class="bw-panel-hint">Fuel type recorded on each listing.</p>
                    </div>
                    @if ($bwData['fuel']->isNotEmpty())
                        <span class="bw-pill">{{ $bwData['fuel']->count() }} fuel types</span>
                    @endif
                </div>
                <div class="bw-panel-body">
                    @if ($bwData['fuel']->isNotEmpty())
                        <div id="fuelStockCount" class="bw-chart"></div>
                    @else
                        <div class="bw-empty">
                            <i class="fas fa-gas-pump" aria-hidden="true"></i>
                            <strong>No fuel data</strong>
                            <span>Set a fuel type on the stock records to see this split.</span>
                        </div>
                    @endif
                </div>
            </section>

            <section class="bw-panel bw-reveal">
                <div class="bw-panel-head">
                    <div>
                        <h3 class="bw-panel-title"><i class="fas fa-shapes bw-ico-purple" aria-hidden="true"></i>Stock by Category</h3>
                        <p class="bw-panel-hint">Deals section per listing, from the category field on the stock record.</p>
                    </div>
                    @if ($bwCategoryRows->isNotEmpty())
                        <span class="bw-pill">{{ $bwCategoryRows->count() }} categories</span>
                    @endif
                </div>
                <div class="bw-panel-body">
                    @if ($bwCategoryRows->isNotEmpty())
                        <div id="categoryStockCount" class="bw-chart"></div>
                    @else
                        <div class="bw-empty">
                            <i class="fas fa-shapes" aria-hidden="true"></i>
                            <strong>No categories assigned yet</strong>
                            <span>
                                @if ($bwCategoryStockTotal > 0)
                                    None of the {{ number_format($bwCategoryStockTotal) }} stock records has a category
                                    that matches a deals section, so there is nothing honest to chart. Setting the
                                    category on the stock records restores this breakdown.
                                @else
                                    There are no stock records to categorise yet.
                                @endif
                            </span>
                        </div>
                    @endif
                </div>
                @if ($bwCategoryRows->isNotEmpty())
                    <p class="bw-footnote">
                        <i class="far fa-info-circle bw-ico-amber" aria-hidden="true"></i>
                        {{ number_format($bwCategoryAssignments) }} category labels across
                        {{ number_format($bwCategoryCategorised) }} of {{ number_format($bwCategoryStockTotal) }} listings
                        &mdash; a listing can sit in more than one section, so the bars total more than the records
                        @if ($bwCategoryUnknown > 0)
                            &mdash; {{ number_format($bwCategoryUnknown) }} {{ $bwCategoryUnknown === 1 ? 'listing has' : 'listings have' }}
                            no category and show as Uncategorized.
                        @else
                            .
                        @endif
                    </p>
                @endif
            </section>
        </div>

        <div class="bw-grid">
            <section class="bw-panel bw-reveal">
                <div class="bw-panel-head">
                    <div>
                        <h3 class="bw-panel-title"><i class="fas fa-coins bw-ico-amber" aria-hidden="true"></i>Price Distribution</h3>
                        <p class="bw-panel-hint">Listed prices grouped into bands, in {{ $bwCurrency }}.</p>
                    </div>
                    @if ($bwMinPrice)
                        <span class="bw-pill">{{ $bwCompactMoney($bwMinPrice) }} &ndash; {{ number_format($bwMaxPrice / 1000000, 2, '.', '') }}M</span>
                    @endif
                </div>
                <div class="bw-panel-body">
                    @if ($bwPrices->isNotEmpty())
                        <div id="priceDistribution" class="bw-chart"></div>
                    @else
                        <div class="bw-empty">
                            <i class="fas fa-coins" aria-hidden="true"></i>
                            <strong>No prices recorded</strong>
                            <span>Add a price to the stock records to see the spread.</span>
                        </div>
                    @endif
                </div>
                @if ($bwMedianPrice !== null)
                    <p class="bw-footnote">
                        <i class="fas fa-equals bw-ico-navy" aria-hidden="true"></i>
                        Median listed price {{ $bwCompactMoney($bwMedianPrice) }} across
                        {{ number_format($bwPrices->count()) }} priced {{ $bwPrices->count() === 1 ? 'listing' : 'listings' }}.
                    </p>
                @endif
            </section>

            <section class="bw-panel bw-reveal">
                <div class="bw-panel-head">
                    <div>
                        <h3 class="bw-panel-title"><i class="fas fa-road bw-ico-navy" aria-hidden="true"></i>Price vs Mileage</h3>
                        <p class="bw-panel-hint">One dot per listing: listed price on the X axis, mileage on the Y axis.</p>
                    </div>
                    <span class="bw-pill">{{ number_format($bwScatter->count()) }} listings</span>
                </div>
                <div class="bw-panel-body">
                    @if ($bwScatter->isNotEmpty())
                        <div id="priceVsMileage" class="bw-chart"></div>
                    @else
                        <div class="bw-empty">
                            <i class="fas fa-road" aria-hidden="true"></i>
                            <strong>No price and mileage pairs</strong>
                            <span>A listing needs both a price and a mileage reading to appear here.</span>
                        </div>
                    @endif
                </div>
            </section>
        </div>

        <section class="bw-panel bw-reveal">
            <div class="bw-panel-head">
                <div>
                    <h3 class="bw-panel-title"><i class="fas fa-globe bw-ico-green" aria-hidden="true"></i>Stock by Origin</h3>
                    <p class="bw-panel-hint">Country and port each listed vehicle is sourced from.</p>
                </div>
                @if ($bwData['country']->isNotEmpty())
                    <span class="bw-pill">{{ $bwData['country']->count() }} locations</span>
                @endif
            </div>
            <div class="bw-panel-body">
                @if ($bwData['country']->isNotEmpty())
                    <div id="countryStockCount" class="bw-chart"></div>
                @else
                    <div class="bw-empty">
                        <i class="fas fa-globe" aria-hidden="true"></i>
                        <strong>No origin data</strong>
                        <span>Set the country field slug on stock records to populate this chart.</span>
                    </div>
                @endif
            </div>
        </section>

        {{-- ------------------------------------------------------------ Leads --}}
        <div class="bw-section bw-reveal-soft">
            <h2>Leads</h2>
            <p>{{ number_format($bwLeadTotal) }} {{ $bwLeadTotal === 1 ? 'lead' : 'leads' }} captured from the site</p>
        </div>

        <div class="bw-grid">
            <section class="bw-panel bw-reveal">
                <div class="bw-panel-head">
                    <div>
                        <h3 class="bw-panel-title"><i class="fas fa-chart-line bw-ico-purple" aria-hidden="true"></i>Leads by Month</h3>
                        <p class="bw-panel-hint">Enquiries captured in each calendar month.</p>
                    </div>
                </div>
                <div class="bw-panel-body">
                    @if ($bwLeadMonths->isNotEmpty())
                        <div id="leadsOverTime" class="bw-chart"></div>
                    @else
                        <div class="bw-empty">
                            <i class="fas fa-chart-line" aria-hidden="true"></i>
                            <strong>No leads yet</strong>
                            <span>Submissions from the quote and contact forms trend here.</span>
                        </div>
                    @endif
                </div>
            </section>

            <section class="bw-panel bw-reveal">
                <div class="bw-panel-head">
                    <div>
                        <h3 class="bw-panel-title"><i class="fas fa-tasks bw-ico-red" aria-hidden="true"></i>Leads by Status</h3>
                        <p class="bw-panel-hint">The status flag on each lead &mdash; new enquiries are saved as active, inactive ones are switched off by staff.</p>
                    </div>
                </div>
                <div class="bw-panel-body">
                    @if ($bwLeadStatus->isNotEmpty())
                        <div id="leadsByStatus" class="bw-chart"></div>
                    @else
                        <div class="bw-empty">
                            <i class="fas fa-tasks" aria-hidden="true"></i>
                            <strong>No leads to classify</strong>
                            <span>Statuses appear once leads are recorded.</span>
                        </div>
                    @endif
                </div>
            </section>
        </div>

        <section class="bw-panel bw-reveal">
            <div class="bw-panel-head">
                <div>
                    <h3 class="bw-panel-title"><i class="fas fa-map-marked-alt bw-ico-orange" aria-hidden="true"></i>Leads by Destination</h3>
                    <p class="bw-panel-hint">Ranked, with each destination's share of total leads.</p>
                </div>
                @can('lead-list')
                    <a class="bw-pill" href="{{ url('lead') }}">Open lead list &rarr;</a>
                @endcan
            </div>
            <div class="bw-panel-body">
                @if ($bwLeadRows->isNotEmpty() && $bwLeadTotal > 0)
                    <div class="bw-scroll">
                        <table class="bw-table">
                            <caption>Share of {{ number_format($bwLeadTotal) }} total {{ $bwLeadTotal === 1 ? 'lead' : 'leads' }}.</caption>
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Destination country</th>
                                    <th scope="col" class="bw-num">Leads</th>
                                    <th scope="col" class="bw-num">Share</th>
                                    <th scope="col">Distribution</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bwLeadRows as $bwIndex => $bwRow)
                                    @php $bwShare = round(($bwRow['count'] / $bwLeadTotal) * 100, 1); @endphp
                                    <tr style="--dash-delay: {{ 300 + $bwIndex * 55 }}ms">
                                        <td class="bw-num">{{ $bwIndex + 1 }}</td>
                                        <td>{{ $bwRow['label'] }}</td>
                                        <td class="bw-num">{{ number_format($bwRow['count']) }}</td>
                                        <td class="bw-num">{{ $bwShare }}%</td>
                                        <td class="bw-share">
                                            <div class="bw-share-track" role="img"
                                                aria-label="{{ $bwShare }} percent of all leads">
                                                <div class="bw-share-bar" style="width: {{ max(2, min(100, $bwShare)) }}%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="bw-empty">
                        <i class="fas fa-map-marked-alt" aria-hidden="true"></i>
                        <strong>No destinations recorded</strong>
                        <span>Destination countries appear as soon as the first lead is submitted.</span>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection

@push('page-scripts')
    <!-- ApexCharts is the only chart dependency this page loads -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        var BW_DATA = @json($bwData);

        document.addEventListener("DOMContentLoaded", function () {
            var LINE = '#e6ecf2';
            var MUTED = '#647586';
            var NAVY = '#123a56';

            // One motion switch for the whole page, matched to the CSS media query below.
            var BW_MOTION = !(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

            /* Count-up on the stat numbers. The server renders the real value twice: a transparent
               sizer that reserves the width (and is what assistive tech reads) plus an absolutely
               positioned overlay that is painted. Ticking the overlay therefore cannot shift layout,
               and without JavaScript the correct figure is already on screen. */
            function countUp(el) {
                var target = parseInt(el.getAttribute('data-count'), 10);
                var live = el.querySelector('.bw-count-live');
                if (!live || isNaN(target) || !BW_MOTION) { return; }

                // Wait for the card's entrance stagger to finish before the digits start rolling.
                var delay = parseInt(getComputedStyle(el).getPropertyValue('--dash-delay'), 10) || 0;
                delay = Math.min(delay, 700) + 140;

                var duration = 900;
                var start = null;

                function paint(value) {
                    live.textContent = value.toLocaleString('en-US');
                }

                function step(ts) {
                    if (start === null) { start = ts; }
                    var p = Math.min(1, (ts - start) / duration);
                    paint(Math.round(target * (1 - Math.pow(1 - p, 3))));
                    if (p < 1) { window.requestAnimationFrame(step); }
                }

                window.setTimeout(function () {
                    paint(0);
                    window.requestAnimationFrame(step);
                }, delay);
            }

            if (BW_MOTION && window.IntersectionObserver) {
                var counters = document.querySelectorAll('.bw-count[data-count]');
                var seen = new WeakSet();
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting || seen.has(entry.target)) { return; }
                        seen.add(entry.target);
                        countUp(entry.target);
                        io.unobserve(entry.target);
                    });
                }, { threshold: 0.3 });
                Array.prototype.forEach.call(counters, function (el) { io.observe(el); });
            }

            function thousands(value) {
                var num = Number(value);
                return (value === null || isNaN(num)) ? '-' : num.toLocaleString('en-US');
            }

            function compact(value) {
                var num = Number(value);
                if (isNaN(num)) { return '-'; }
                if (Math.abs(num) >= 1000000) { return (num / 1000000).toFixed(num % 1000000 === 0 ? 0 : 1) + 'M'; }
                if (Math.abs(num) >= 1000) { return (num / 1000).toFixed(num % 1000 === 0 ? 0 : 1) + 'K'; }
                return String(num);
            }

            // Price axes and tooltips carry the currency up front, matching the "PKR 6.23M" style the
            // stat cards use, instead of a bare "6.2M" that could be read as any currency.
            function money(value) {
                return BW_DATA.currency + ' ' + compact(value);
            }

            // A container that cannot host a chart still needs to say so out loud.
            function note(selector, text) {
                var el = document.querySelector(selector);
                if (!el) { return false; }
                el.textContent = '';
                var box = document.createElement('div');
                box.className = 'bw-empty';
                var strong = document.createElement('strong');
                strong.textContent = text;
                box.appendChild(strong);
                el.appendChild(box);
                return true;
            }

            function render(selector, options) {
                var el = document.querySelector(selector);
                if (!el) { return; }
                if (typeof window.ApexCharts === 'undefined') {
                    note(selector, 'Charts could not be loaded. Reload the page to try again.');
                    return;
                }

                options.chart = Object.assign({ fontFamily: 'Barlow, sans-serif', foreColor: '#22313f' }, options.chart);
                options.chart.toolbar = options.chart.toolbar || { show: false };
                options.chart.zoom = options.chart.zoom || { enabled: false };
                // Animated draw-in; switched off entirely when the user prefers reduced motion.
                options.chart.animations = BW_MOTION
                    ? { enabled: true, speed: 700, easing: 'easeinout', animateGradually: { enabled: true, delay: 90 }, dynamicDimension: true }
                    : { enabled: false };
                options.grid = options.grid || {
                    borderColor: LINE,
                    strokeDashArray: 4,
                    yaxis: { lines: { show: true } },
                    xaxis: { lines: { show: false } }
                };
                options.dataLabels = options.dataLabels || { enabled: false };
                options.markers = options.markers || { size: 0, hover: { sizeOffset: 3 } };
                options.legend = options.legend || { position: 'bottom', labels: { colors: MUTED } };
                options.tooltip = options.tooltip || { y: { formatter: thousands } };
                options.responsive = options.responsive || [{
                    breakpoint: 640,
                    options: {
                        chart: { height: 250 },
                        legend: { fontSize: '11px' },
                        // Narrow screens keep tick text horizontal; 3-letter months and 10px labels
                        // are what fit. For horizontal bars the category names live on yaxis.
                        xaxis: { labels: { rotate: 0, rotateAlways: false, hideOverlappingLabels: false, style: { fontSize: '10px' } } },
                        yaxis: { labels: { style: { fontSize: '10px' }, maxWidth: 130 } }
                    }
                }];

                new window.ApexCharts(el, options).render();
            }

            var labelStyle = { fontSize: '12px', fontWeight: 600, colors: MUTED };

            render('#barChart', {
                chart: { type: 'bar', height: 300 },
                series: [{ name: 'Records', data: BW_DATA.entities.data }],
                colors: BW_DATA.palette,
                plotOptions: { bar: { horizontal: false, distributed: true, columnWidth: '46%', borderRadius: 8 } },
                fill: { opacity: 0.95 },
                xaxis: {
                    type: 'category',
                    categories: BW_DATA.entities.labels,
                    labels: { style: labelStyle, rotate: 0, rotateAlways: false, hideOverlappingLabels: false },
                    title: { text: 'Catalogue group', style: { fontSize: '12px', fontWeight: 600 } }
                },
                yaxis: { labels: { style: labelStyle, formatter: thousands }, title: { text: 'Records', style: { fontSize: '12px', fontWeight: 600 } } },
                tooltip: { y: { formatter: thousands } }
            });

            render('#pieChart', {
                chart: { type: 'donut', height: 300 },
                series: BW_DATA.status.data,
                labels: BW_DATA.status.labels,
                colors: ['#1c8f5a', '#e31e25'],
                stroke: { width: 2, colors: ['#ffffff'] },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '68%',
                            labels: {
                                show: true,
                                name: { fontSize: '14px', fontWeight: 600, color: MUTED },
                                value: { fontSize: '22px', fontWeight: 700, color: NAVY },
                                total: {
                                    show: true,
                                    label: 'Records',
                                    fontSize: '12px',
                                    color: MUTED,
                                    formatter: function () {
                                        return thousands(BW_DATA.status.data.reduce(function (a, b) { return a + Number(b); }, 0));
                                    }
                                }
                            }
                        }
                    }
                }
            });

            /* Catalogue growth is grouped by calendar month across every year in the database, so the
               axis shows short month names, never rotated, and the title says the range. tickAmount is
               deliberately not used: on a category axis ApexCharts then drops ticks to fit.
               xaxis.type 'category' also stops any date parsing of the tick text. */
            function monthAxis() {
                return {
                    type: 'category',
                    categories: BW_DATA.monthsShort,
                    labels: {
                        style: labelStyle,
                        rotate: 0,
                        rotateAlways: false,
                        hideOverlappingLabels: false,
                        formatter: function (value) { return value; }
                    },
                    title: { text: 'Calendar month (all years)', offsetX: 0, style: { fontSize: '12px', fontWeight: 600 } }
                };
            }

            // Full month name in the tooltip, formatted count per series. ApexCharts 8 hands the
            // formatter the tick position rather than the label, so dataPointIndex is the reliable key.
            function monthTooltip() {
                return {
                    shared: true,
                    x: {
                        formatter: function (value, opts) {
                            var i = (opts && typeof opts.dataPointIndex === 'number')
                                ? opts.dataPointIndex
                                : BW_DATA.monthsShort.indexOf(value);
                            return (i >= 0 && BW_DATA.months[i]) ? BW_DATA.months[i] : String(value);
                        }
                    },
                    y: { formatter: thousands }
                };
            }

            render('#lineChart', {
                chart: { type: 'line', height: 300 },
                series: BW_DATA.monthly,
                colors: ['#e31e25', '#ffb400', '#3aa0ff'],
                stroke: { width: 3, curve: 'smooth' },
                markers: { size: 4, colors: ['#ffffff'], strokeColors: ['#e31e25', '#ffb400', '#3aa0ff'], strokeWidth: 2 },
                xaxis: monthAxis(),
                yaxis: {
                    forceNiceScale: true,
                    labels: { style: labelStyle, formatter: thousands },
                    title: { text: 'New records', style: { fontSize: '12px', fontWeight: 600 } }
                },
                tooltip: monthTooltip()
            });

            render('#areaChart', {
                chart: { type: 'area', height: 300 },
                series: BW_DATA.cumulative,
                colors: ['#e31e25', '#ffb400', '#3aa0ff'],
                stroke: { width: 2.5, curve: 'smooth' },
                fill: { type: 'gradient', gradient: { shadeIntensity: 0.5, opacityFrom: 0.45, opacityTo: 0.12, stops: [0, 88, 100] } },
                xaxis: monthAxis(),
                yaxis: {
                    forceNiceScale: true,
                    labels: { style: labelStyle, formatter: thousands },
                    title: { text: 'Cumulative records', style: { fontSize: '12px', fontWeight: 600 } }
                },
                tooltip: monthTooltip()
            });

            function horizontalBars(selector, rows, seriesName, categoryTitle, mutedLabel) {
                if (!rows || !rows.length) { return note(selector, 'No data to chart yet.'); }

                var palette = BW_DATA.palette;
                var names = rows.map(function (row) { return String(row.label); });
                var colors = rows.map(function (row, i) {
                    return mutedLabel && row.label === mutedLabel ? '#b9c6d4' : palette[i % palette.length];
                });

                return render(selector, {
                    chart: { type: 'bar', height: Math.max(260, rows.length * 36) },
                    series: [{ name: seriesName, data: rows.map(function (row) { return row.count; }) }],
                    colors: colors,
                    plotOptions: { bar: { horizontal: true, distributed: true, borderRadius: 6, barHeight: '62%' } },
                    dataLabels: {
                        enabled: true,
                        textAnchor: 'start',
                        offsetX: 4,
                        formatter: thousands,
                        style: { fontSize: '12px', fontWeight: 700, colors: ['#123a56'] }
                    },
                    legend: { show: false },
                    // ApexCharts keeps the category axis in xaxis even when bar.horizontal is true, so
                    // the names have to be passed there; without xaxis.categories the left axis falls
                    // back to 1..n indices while the bars themselves stay correct.
                    xaxis: {
                        categories: names,
                        labels: { style: labelStyle, formatter: thousands },
                        title: { text: seriesName, style: { fontSize: '12px', fontWeight: 600 } }
                    },
                    // maxWidth lifts the 110px default that clipped "United Arab Emirates - Dubai" and
                    // "Pakistan - Karachi" to an ellipsis.
                    yaxis: {
                        labels: {
                            style: { fontSize: '12.5px', fontWeight: 600, colors: MUTED },
                            maxWidth: 200,
                            formatter: function (value) { return value; }
                        },
                        title: { text: categoryTitle, style: { fontSize: '12px', fontWeight: 600 } }
                    },
                    // Tooltip header is the category name (Petrol, UAE - Dubai, New Arrivals),
                    // then "Listings: n" - so only the value formatter is overridden here.
                    tooltip: { y: { formatter: thousands } },
                    responsive: [{
                        breakpoint: 640,
                        options: {
                            chart: { height: Math.max(240, rows.length * 34) },
                            xaxis: { labels: { style: { fontSize: '10px' }, formatter: thousands } },
                            // 160px of category gutter at 10px keeps "Pakistan - Karachi" whole inside a
                            // 273px mobile panel; the 124px default clipped it.
                            yaxis: { labels: { style: { fontSize: '10px' }, maxWidth: 160, formatter: function (value) { return value; } } }
                        }
                    }]
                });
            }

            horizontalBars('#fuelStockCount', BW_DATA.fuel, 'Listings', 'Fuel type');
            horizontalBars('#countryStockCount', BW_DATA.country, 'Listings', 'Origin location');
            // Categories overlap (one listing can hold several), so bars rather than a donut:
            // a pie would imply the groups add up to one whole.
            horizontalBars('#categoryStockCount', BW_DATA.category, 'Listings', 'Deals section', 'Uncategorized');

            render('#priceDistribution', {
                chart: { type: 'histogram', height: 300 },
                series: [{ name: 'Listings', data: BW_DATA.prices }],
                colors: [NAVY],
                plotOptions: { bar: { horizontal: false, columnWidth: '94%', borderRadius: 4 } },
                legend: { show: false },
                xaxis: {
                    // Four "PKR 6.2M" ticks fit a half-width panel at 1366px; six of them touched.
                    tickAmount: 4,
                    title: { text: 'Listed price (' + BW_DATA.currency + ')', style: { fontSize: '12px', fontWeight: 600 } },
                    labels: { style: { fontSize: '11px', colors: MUTED }, formatter: money }
                },
                yaxis: {
                    forceNiceScale: true,
                    title: { text: 'Listings', style: { fontSize: '12px', fontWeight: 600 } },
                    labels: { style: labelStyle, formatter: thousands }
                },
                tooltip: {
                    x: { formatter: money },
                    y: { formatter: function (value) { return thousands(value) + (Number(value) === 1 ? ' listing' : ' listings'); } }
                },
                // Five "PKR 23.1M" ticks overlap inside a 273px mobile panel, so the narrow layout
                // drops to three.
                responsive: [{
                    breakpoint: 640,
                    options: {
                        chart: { height: 250 },
                        xaxis: { tickAmount: 3, title: { text: 'Listed price (' + BW_DATA.currency + ')' }, labels: { style: { fontSize: '10px' }, formatter: money } },
                        yaxis: { labels: { style: { fontSize: '10px' }, formatter: thousands } }
                    }
                }]
            });

            render('#priceVsMileage', {
                chart: { type: 'scatter', height: 300 },
                series: [{ name: 'Listings', data: BW_DATA.scatter }],
                colors: ['#3aa0ff'],
                legend: { show: false },
                markers: { size: 5, strokeWidth: 0, hover: { sizeOffset: 2.5 } },
                xaxis: {
                    tickAmount: 4,
                    title: { text: 'Listed price (' + BW_DATA.currency + ')', style: { fontSize: '12px', fontWeight: 600 } },
                    labels: { style: { fontSize: '11px', colors: MUTED }, formatter: money }
                },
                yaxis: {
                    forceNiceScale: true,
                    title: { text: 'Mileage (km)', style: { fontSize: '12px', fontWeight: 600 } },
                    labels: { style: labelStyle, formatter: thousands }
                },
                tooltip: {
                    shared: false,
                    x: { formatter: money },
                    // ApexCharts 8 ignores tooltip.y.title.text; the formatter's return value is used
                    // verbatim, hence the explicit spacing so it reads "Mileage: 129,600 km".
                    y: {
                        title: { formatter: function () { return 'Mileage: '; } },
                        formatter: function (value) { return thousands(value) + ' km'; }
                    }
                },
                responsive: [{
                    breakpoint: 640,
                    options: {
                        chart: { height: 250 },
                        xaxis: { tickAmount: 3, title: { text: 'Listed price (' + BW_DATA.currency + ')' }, labels: { style: { fontSize: '10px' }, formatter: money } },
                        yaxis: { labels: { style: { fontSize: '10px' }, formatter: thousands } }
                    }
                }]
            });

            render('#leadsOverTime', {
                chart: { type: 'line', height: 290 },
                series: [{ name: 'Leads', data: BW_DATA.leadsTime.data }],
                colors: ['#e31e25'],
                stroke: { width: 3, curve: 'smooth' },
                markers: { size: 5, colors: ['#ffffff'], strokeColors: ['#e31e25'], strokeWidth: 2 },
                xaxis: {
                    // 'category' + an identity formatter: the ticks are month-year strings such as
                    // "Sep 2026" and must never be re-parsed as dates ("1 Sep 2026").
                    type: 'category',
                    categories: BW_DATA.leadsTime.labels,
                    title: { text: 'Month', style: { fontSize: '12px', fontWeight: 600 } },
                    labels: {
                        style: labelStyle,
                        rotate: 0,
                        rotateAlways: false,
                        hideOverlappingLabels: false,
                        formatter: function (value) { return value; }
                    }
                },
                yaxis: {
                    forceNiceScale: true,
                    labels: { style: labelStyle, formatter: thousands },
                    title: { text: 'Leads', style: { fontSize: '12px', fontWeight: 600 } }
                },
                tooltip: {
                    y: { formatter: function (value) { return thousands(value) + (Number(value) === 1 ? ' lead' : ' leads'); } }
                }
            });

            render('#leadsByStatus', {
                chart: { type: 'donut', height: 290 },
                series: BW_DATA.leadsStatus.data,
                labels: BW_DATA.leadsStatus.labels,
                colors: ['#1c8f5a', '#e31e25', '#ffb400', '#3aa0ff'],
                stroke: { width: 2, colors: ['#ffffff'] },
                legend: { position: 'bottom', fontSize: '12px' },
                plotOptions: { pie: { donut: { size: '66%' } } },
                tooltip: {
                    y: {
                        formatter: function (value) {
                            var total = BW_DATA.leadsStatus.data.reduce(function (a, b) { return a + Number(b); }, 0);
                            var pct = total ? (Number(value) / total * 100).toFixed(1) : '0.0';
                            return thousands(value) + ' (' + pct + '%)';
                        }
                    }
                }
            });
        });
    </script>
@endpush
