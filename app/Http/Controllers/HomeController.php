<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Agent;
use App\Models\Compaign;
use App\Models\CompaignAgent;
use App\Models\CompaignAgentCustomer;
use App\Models\Make;
use App\Models\Package;
use App\Models\VModel;
use App\Models\Visitor;
use Auth, Mail, Carbon\Carbon, DB;
use App\Mail\SendMail;
// use Shetabit\Visitor\src\Facades\Visitor;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    public function test_mail()
    {
        $testMailData = [
            'title' => 'Test Email From bwagen.com',
            'body' => 'This is the body of test email.'
        ];

        Mail::to('saadasif116@gmail.com')->send(new SendMail($testMailData));

        dd('Success! Email has been sent successfully.');
    }

    public function visitor_dashboard()
    {
        $visitors = Visitor::orderBy('id', 'desc')->get();
        $totalVisits = Visitor::count();
        $uniqueVisitors = Visitor::distinct('ip')->count('ip');
        $mostVisitedUrls = Visitor::select('url')
            ->groupBy('url')
            ->orderByRaw('COUNT(*) DESC')
            ->get();
        $groupedVisitors = Visitor::select('ip', 'country', DB::raw('count(*) as count'))
            ->groupBy('ip', 'country')
            ->orderByRaw('MAX(id) DESC')
            ->get();

        return view('visitor_dashboard', compact('visitors', 'totalVisits', 'uniqueVisitors', 'groupedVisitors', 'mostVisitedUrls'));
    }

    public function index(Request $request)
    {
        $role = strtolower(Auth::user()->roles->pluck('name')[0]);
        $makesCount = Make::count();
        $modelsCount = VModel::count();
        $packagesCount = Package::count();

        $activeCount = Make::where('status', 1)->count() + VModel::where('status', 1)->count() + Package::where('status', 1)->count();
        $inactiveCount = Make::where('status', 0)->count() + VModel::where('status', 0)->count() + Package::where('status', 0)->count();

        // Monthly data for line and area charts
        $months = collect(range(1, 12))->map(fn ($m) => Carbon::create()->month($m)->format('F'))->toArray();

        $makesByMonth = Make::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray(); // Convert to array

        $modelsByMonth = VModel::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray(); // Convert to array

        $packagesByMonth = Package::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray(); // Convert to array

        // Growth Trends
        $makesGrowth = Make::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->pluck('count')
            ->toArray(); // Convert to array

        $modelsGrowth = VModel::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->pluck('count')
            ->toArray(); // Convert to array

        $packagesGrowth = Package::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->pluck('count')
            ->toArray(); // Convert to array

        $makes = Make::select('id', 'name', 'logo')->get();

        // stocks.category does NOT hold a field_slug id: StockController::store/update (and the
        // "Category" multi-select in stock/create.blade.php) save it as a comma-joined list of
        // sections.id values, so the previous field_slugs sub-select returned NULL for all 86 rows.
        // Split that list with FIND_IN_SET and label it from sections.name. A stock can sit in
        // several sections, so these group counts are assignments and may exceed the row count;
        // rows with no category are counted separately and shown as "Uncategorized".
        $stockCountByCategory = DB::table('stocks')
            ->join('sections', function ($join) {
                $join->on(DB::raw("find_in_set(sections.id, replace(stocks.category, ' ', ''))"), '>', DB::raw('0'))
                    ->whereNull('sections.deleted_at');
            })
            ->whereNull('stocks.deleted_at')
            ->select(DB::raw('sections.name as category'), DB::raw('count(*) as count'))
            ->groupBy('sections.id', 'sections.name')
            ->orderByDesc('count')
            ->get();

        $stockCategoriesUncategorized = DB::table('stocks')
            ->whereNull('deleted_at')
            ->whereRaw("trim(coalesce(category, '')) = ''")
            ->count();

        // Same base table/filter as the two queries above so the category card's numbers add up.
        $stockCategoriesTotal = DB::table('stocks')->whereNull('deleted_at')->count();

        // The label is taken verbatim from field_slugs.value so the dashboard shows the same casing
        // the admin uses ("Petrol", "Pakistan - Karachi", "MPV / Van") instead of an uppercased mash-up.
        $stockCountByFuel = DB::table('stocks')
            ->select(DB::raw('(select value from field_slugs where id = fuel order by created_at desc limit 1) as fuel'), DB::raw('count(*) as count'))
            ->groupBy('fuel')
            ->get();

        $priceDistribution = DB::table('stocks')
            ->select('price')
            ->get();

        $priceVsMileage = DB::table('stocks')
            ->select('price', 'mileage')
            ->get();

        $stockCountByCountry = DB::table('stocks')
            ->select(DB::raw('(select value from field_slugs where id = country order by created_at desc limit 1) as country'), DB::raw('count(*) as count'))
            ->groupBy('country')
            ->get();

        // Get lead count by destination country
        $leadsByCountry = DB::table('leads')
        ->select(DB::raw('destination_country, count(*) as count'))
        ->groupBy('destination_country')
        ->get();

        // Get lead count by status
        $leadsByStatus = DB::table('leads')
            ->select(DB::raw('status, count(*) as count'))
            ->groupBy('status')
            ->get();

        // Get the number of leads created over time (by month)
        $leadsByMonth = DB::table('leads')
            ->select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month, count(*) as count'))
            ->groupBy(DB::raw('DATE_FORMAT(created_at, "%Y-%m")'))
            ->get();

        return view('home', compact(
            'makesCount', 'modelsCount', 'packagesCount',
            'activeCount', 'inactiveCount',
            'months', 'makesByMonth', 'modelsByMonth', 'packagesByMonth',
            'makesGrowth', 'modelsGrowth', 'packagesGrowth', 'makes',
            'stockCountByCategory',
            'stockCategoriesUncategorized',
            'stockCategoriesTotal',
            'stockCountByFuel',
            'priceDistribution',
            'priceVsMileage',
            'stockCountByCountry',
            'leadsByCountry', 'leadsByStatus', 'leadsByMonth'
        ));
    }
}
