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

        $stockCountByCategory = DB::table('stocks')
        ->select(DB::raw('(select UPPER(value) from field_slugs where id = category order by created_at desc limit 1) as category'), DB::raw('count(*) as count'))
        ->groupBy('category')
        ->get();

        $stockCountByFuel = DB::table('stocks')
            ->select(DB::raw('(select UPPER(value) from field_slugs where id = fuel order by created_at desc limit 1) as fuel'), DB::raw('count(*) as count'))
            ->groupBy('fuel')
            ->get();

        $priceDistribution = DB::table('stocks')
            ->select('price')
            ->get();

        $priceVsMileage = DB::table('stocks')
            ->select('price', 'mileage')
            ->get();

        $stockCountByCountry = DB::table('stocks')
            ->select(DB::raw('(select UPPER(value) from field_slugs where id = country order by created_at desc limit 1) as country'), DB::raw('count(*) as count'))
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
            'stockCountByFuel',
            'priceDistribution',
            'priceVsMileage',
            'stockCountByCountry',
            'leadsByCountry', 'leadsByStatus', 'leadsByMonth'
        ));
    }
}
