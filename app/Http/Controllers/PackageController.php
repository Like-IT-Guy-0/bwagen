<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Make;
use App\Models\VModel;
use App\Models\Package;
use App\Models\User;
use App\Http\Requests\MakeStoreRequest;
use App\Models\Role;
use Hash, File, Auth;

class PackageController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:package-list', ['only' => ['index']]);
        $this->middleware('permission:package-show', ['only' => ['show']]);
        $this->middleware('permission:package-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:package-edit', ['only' => ['edit']]);
        $this->middleware('permission:package-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $data = Package::with(['make', 'model'])->orderBy('created_at', 'DESC')->get();
        return view('package.index', compact('data'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function fetchModels(Request $request)
    {
        $make_id = $request->input('make_id');
        $models = VModel::where('make_id', $make_id)->get();

        return response()->json($models);
    }

    public function fetchPackages(Request $request)
    {
        $model_id = $request->input('model_id');
        $packages = Package::where('model_id', $model_id)->get();

        return response()->json($packages);
    }

    public function create()
    {
        $makes = Make::all();
        $models = VModel::all();
        return view('package.create', compact('makes', 'models'));
    }

    public function store(MakeStoreRequest $request)
    {
        $id = '';
        $client = '';

        try {
            if ($request->id != '') {
                $client = Package::findorFail($request->id);
                $id = $client->id;
                $client->updated_by = Auth::user()->id;
            } else {
                $client = new Package();
                $client->id = $id;
                $client->status = 1;
                $client->created_by = Auth::user()->id;
            }

            $client->name = $request->name;
            $client->make_id = $request->make_id;
            $client->model_id = $request->model_id;

            if ($client->save()) {
                return response()->json(
                    [
                        'success' => true,
                        'data' => ['id' => $id],
                        'message' => 'Package saved.',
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
        $data = Package::findorFail($request->id);
        return view('package.show', compact('data'));
    }

    public function edit(Request $request)
    {
        $makes = Make::all();
        $data = Package::findorFail($request->id);
        $models = VModel::all();
        return view('package.create', compact('makes', 'models', 'data'));
    }

    public function destroy($id)
    {
        $data = Package::findorFail($id);

        if ($data->delete()) {
            return response()->json(
                [
                    'success' => true,
                    'message' => 'Package Deleted Successfully',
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
