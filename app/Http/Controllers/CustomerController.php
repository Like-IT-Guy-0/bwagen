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
use Hash,File,Auth,Str;

class CustomerController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:customer-list', ['only' => ['index']]);
        $this->middleware('permission:customer-show', ['only' => ['show']]);
        $this->middleware('permission:customer-create', ['only' => ['create']]);
        $this->middleware('permission:customer-edit', ['only' => ['edit']]);
        $this->middleware('permission:customer-delete', ['only' => ['destroy']]);
    }

    public function searchCustomer(Request $request)
    {
        $customers = CompaignAgentCustomer::select('id', 'compaign_id', 'name')->where('name', 'LIKE','%'. $request->name . '%')->OrderBy('created_at', 'DESC')->get();

        foreach($customers as $key => $value) {
            $customers[$key]->compaign_id = $value->campaign->id;
            $customers[$key]->compaign_name = $value->campaign->compaign_name;
        }

        return response()->json(
            [
                'success' => true,
                'data' => $customers,
                'message' => 'Customer List.',
            ],
            200,
        );
    }

    public function getCustomer(Request $request)
    {
        $customers = CompaignAgentCustomer::where('id', $request->id)->first();
        return response()->json(
            [
                'success' => true,
                'data' => $customers,
                'message' => 'Customer Details.',
            ],
            200);
    }

    public function index()
    {
        $customers = CompaignAgentCustomer::OrderBy('created_at', 'ASC')->latest()->paginate(10);
        return view('customers.index', compact('customers'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        $model = CompaignAgentCustomer::class;
        $compaigns = Compaign::with('compaignScripts')->get();
        return view('customers.create', compact('compaigns', 'model'));
    }

    public function store(Create $request)
    {
        $id = Str::uuid()->toString();
        $customer = '';

        try {
            if ($request->id != '') {
                $customer = CompaignAgentCustomer::findorFail($request->id);
                $id = $customer->id;
                $customer->updated_by = Auth::user()->id;
            } else {
                $customer = new CompaignAgentCustomer();
                $customer->id = $id;
                $customer->status = 1;
                $customer->created_by = Auth::user()->id;
            }

            $customer->order_id = $request->order_id;
            $customer->name = $request->name;
            $customer->contact = $request->contact;
            $customer->caller_id = $request->caller_id;
            $customer->email = $request->email;
            $customer->notes = $request->notes;
            $customer->compaign_id = $request->compaign_id;

            if ($customer->save()) {
                $fields = array();

                $tempScript = CompaignScript::select('title')->where('id', $request->script_select)->first();

                $script = [
                    "script_title" => $tempScript->title,
                    "script_description" => $request->script_section,
                ];

                if(isset($request->field_name) && isset($request->field)) {
                    foreach($request->field_name as $index => $value) {
                        $fields[$value] = $request->field[$index];
                    }

                    // foreach($request->field_name as $index => $value) {
                    //     $fields[$index] = [
                    //         $value => [
                    //             $request->field[$index]
                    //             ]
                    //         ];
                    // }
                    $additionData = [
                        'fields' => $fields,
                        'script' => $script,
                    ];

                    $customerCampaign = new CustomerCampaign();
                    $customerCampaign->campaign_id = $request->compaign_id;
                    $customerCampaign->customer_id = $customer->id;
                    $customerCampaign->data = json_encode($additionData);

                    if($customerCampaign->save()) {
                        return response()->json(
                            [
                                'success' => true,
                                'data' => ['id' => $id],
                                'message' => 'Customer saved.',
                            ],
                            200,
                        );
                    }
                }
            }
        } catch (Exception $err) {
            return response()->json(
                [
                    'success' => false,
                    'data' => [],
                    'message' => $err->getMessage(),
                ],
                404,
            );
        }
    }

    public function show(Request $request)
    {
        $customer = CompaignAgentCustomer::findorFail($request->id);
        return view('customers.show', compact('customer'));
    }

    public function edit(Request $request)
    {
        $data = CompaignAgentCustomer::findorFail($request->id);
        $compaigns = Compaign::with('compaignScripts')->get();
        return view('customers.create', compact('data', 'compaigns'));
    }

    public function destroy($id)
    {
        $data = CompaignAgentCustomer::findorFail($id);

        if ($data->delete()) {
            return response()->json(
                [
                    'success' => true,
                    'message' => 'Customer Deleted Successfully',
            ],
            404);
        }

        return response()->json(
            [
                'success' => false,
                'data' => [],
                'message' => 'Opps! something went wrong try again.',
            ],
            404,
        );
    }

    // public function store(CustomerStoreRequest $request)
    // {
    //     $id = Str::uuid()->toString();
    //     $customer = '';

    //     try {
    //         if ($request->id != '') {
    //             $customer = CompaignAgentCustomer::findorFail($request->id);
    //             $id = $customer->id;
    //             $customer->updated_by = Auth::user()->id;
    //         } else {
    //             $customer = new CompaignAgentCustomer();
    //             $customer->id = $id;
    //             $customer->status = 1;
    //             $customer->created_by = Auth::user()->id;
    //         }

    //         $customer->order_id = $request->order_id;
    //         $customer->name = $request->name;
    //         $customer->contact = $request->contact;
    //         $customer->caller_id = $request->caller_id;
    //         $customer->email = $request->email;
    //         $customer->notes = $request->notes;
    //         $customer->compaign_id = $request->compaign_id;

    //         if ($customer->save()) {
    //             return response()->json(
    //                 [
    //                     'success' => true,
    //                     'data' => ['id' => $id],
    //                     'message' => 'Customer saved.',
    //                 ],
    //                 200,
    //             );
    //         }
    //     } catch (Exception $err) {
    //         return response()->json(
    //             [
    //                 'success' => false,
    //                 'data' => [],
    //                 'message' => $err->getMessage(),
    //             ],
    //             404,
    //         );
    //     }
    // }
}
