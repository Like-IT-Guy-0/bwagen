<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\FieldSlug;
use App\Models\User;
use App\Http\Requests\FieldStoreRequest;
use App\Models\Role;
use Hash, File, Auth;

class FieldController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:field-list', ['only' => ['index']]);
        $this->middleware('permission:field-show', ['only' => ['show']]);
        $this->middleware('permission:field-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:field-edit', ['only' => ['edit']]);
        $this->middleware('permission:field-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $data = FieldSlug::OrderBy('created_at', 'DESC')->get();
        return view('field.index', compact('data'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        return view('field.create');
    }

    public function store(FieldStoreRequest $request)
    {
        $id = '';
        $client = '';

        try {
            if ($request->id != '') {
                $client = FieldSlug::findorFail($request->id);
                $id = $client->id;
                $client->updated_by = Auth::user()->id;
            } else {
                $client = new FieldSlug();
                $client->id = $id;
                $client->status = 1;
                $client->created_by = Auth::user()->id;
            }

            $client->field = strtolower($request->field);
            $client->value = strtolower($request->value);

            if ($client->save()) {
                return response()->json(
                    [
                        'success' => true,
                        'data' => ['id' => $id],
                        'message' => 'Field Slug saved.',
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
        $data = FieldSlug::findorFail($request->id);
        return view('field.show', compact('data'));
    }

    public function edit(Request $request)
    {
        $data = FieldSlug::findorFail($request->id);
        return view('field.create', compact('data'));
    }

    public function destroy($id)
    {
        $data = FieldSlug::findorFail($id);

        if ($data->delete()) {
            return response()->json(
                [
                    'success' => true,
                    'message' => 'Field Slug Deleted Successfully',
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
