<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Make;
use App\Models\VModel;
use App\Models\User;
use App\Http\Requests\MakeStoreRequest;
use App\Models\Role;
use Hash, File, Auth;

class ModelController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:model-list', ['only' => ['index']]);
        $this->middleware('permission:model-show', ['only' => ['show']]);
        $this->middleware('permission:model-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:model-edit', ['only' => ['edit']]);
        $this->middleware('permission:model-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $data = VModel::with('make')->orderBy('created_at', 'DESC')->get();
        return view('model.index', compact('data'))->with('i', (request()->input('page', 1) - 1) * 10);
    }

    public function create()
    {
        $makes = Make::all();
        return view('model.create', compact('makes'));
    }

    public function store(MakeStoreRequest $request)
    {
        $id = '';
        $client = '';

        try {
            if ($request->id != '') {
                $client = VModel::findorFail($request->id);
                $id = $client->id;
                $client->updated_by = Auth::user()->id;
            } else {
                $client = new VModel();
                $client->id = $id;
                $client->status = 1;
                $client->created_by = Auth::user()->id;
            }

            $client->name = $request->name;
            $client->make_id = $request->make_id;

            if ($client->save()) {
                return response()->json(
                    [
                        'success' => true,
                        'data' => ['id' => $id],
                        'message' => 'Model saved.',
                    ],
                    200,
                );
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
        $data = VModel::findorFail($request->id);
        return view('model.show', compact('data'));
    }

    public function edit(Request $request)
    {
        $makes = Make::all();
        $data = VModel::findorFail($request->id);
        return view('model.create', compact('makes', 'data'));
    }

    public function destroy($id)
    {
        $data = VModel::findorFail($id);

        if ($data->delete()) {
            return response()->json(
                [
                    'success' => true,
                    'message' => 'Model Deleted Successfully',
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
