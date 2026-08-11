<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\{
    CompaignAgentCustomer,
    CustomerCampaign,
    Compaign,
    User,
    Role,
    CompaignScript,
};
use App\Http\Requests\CustomerStoreRequest as Create;
use Hash,File,Auth,Str,Carbon\Carbon;

class ReportController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:customer-report', ['only' => ['customerReport']]);
        $this->middleware('permission:campaign-report', ['only' => ['campaignReport']]);
    }

    public function customerReport(Request $request)
    {
        $customers = array();
        if($request->dates) {
            $dateRange = explode("-", $request->dates);
            $date1 = trim(str_replace("/", "-", date('Y-m-d',strtotime($dateRange[0]))));
            $date2 = trim(str_replace("/", "-", date('Y-m-d',strtotime($dateRange[1]))));

            $customers = CompaignAgentCustomer::whereBetween('created_at', [$date1, $date2])->OrderBy('created_at', 'ASC')->latest()->paginate(10);
        }
        else{
            $customers = CompaignAgentCustomer::OrderBy('created_at', 'ASC')->latest()->paginate(10);
        }

        return view('reports.customer', compact('customers'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function campaignReport(Request $request)
    {
        $campaigns = array();
        $campaignList = Compaign::select('id', 'compaign_name')->where('status', 1)->get();

        if($request->dates) {
            $dateRange = explode("-", $request->dates);
            $date1 = trim(str_replace("/", "-", date('Y-m-d',strtotime($dateRange[0]))));
            $date2 = trim(str_replace("/", "-", date('Y-m-d',strtotime($dateRange[1]))));

            $campaigns = Compaign::whereBetween('created_at', [$date1, $date2])->where('status', 1)->OrderBy('created_at', 'ASC')->latest()->paginate(10);


        }
        else if($request->campaign_id) {
            if($request->campaign_id != "") {
                $campaigns = Compaign::where('id', $request->campaign_id)->where('status', 1)->OrderBy('created_at', 'ASC')->latest()->paginate(10);
            }
        }
        else{
            $campaigns = Compaign::where('status', 1)->OrderBy('created_at', 'ASC')->latest()->paginate(10);
        }

        return view('reports.campaign', compact('campaigns', 'campaignList'))->with('i', (request()->input('page', 1) - 1) * 5);
    }
}
