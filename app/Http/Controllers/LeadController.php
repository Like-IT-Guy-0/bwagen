<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\User;
use App\Models\Role;
use Hash, File, Auth;

class LeadController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:lead-list', ['only' => ['index']]);
        $this->middleware('permission:lead-show', ['only' => ['show']]);
        $this->middleware('permission:lead-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $data = Lead::OrderBy('created_at', 'DESC')->get();
        return view('lead.index', compact('data'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function show(Request $request)
    {
        $data = Lead::findorFail($request->id);
        return view('lead.show', compact('data'));
    }

    public function destroy($id)
    {
        $data = Lead::findorFail($id);

        if ($data->delete()) {
            return response()->json(
                [
                    'success' => true,
                    'message' => 'Lead Deleted Successfully',
                ],
                200,
            );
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
}
