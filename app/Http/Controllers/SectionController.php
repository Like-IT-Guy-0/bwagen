<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Section;
use App\Models\Stock;
use App\Models\User;
use App\Http\Requests\SectionStoreRequest;
use App\Models\Role;
use Hash, File, Auth;

class SectionController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:section-list', ['only' => ['index']]);
        $this->middleware('permission:section-show', ['only' => ['show']]);
        $this->middleware('permission:section-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:section-edit', ['only' => ['edit']]);
        $this->middleware('permission:section-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $data = Section::OrderBy('id', 'DESC')->latest()->paginate(10);
        return view('section.index', compact('data'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        $stocks = Stock::with('model:id,name')
                    ->select('id', 'title_image', 'model_id')
                    ->orderBy('created_at', 'desc')
                    ->get();
        return view('section.create', compact('stocks'));
    }

    public function store(SectionStoreRequest $request)
    {
        $id = '';
        $client = '';

        try {
            if ($request->id != '') {
                $client = Section::findorFail($request->id);
                $id = $client->id;
                $client->updated_by = Auth::user()->id;
            } else {
                $client = new Section();
                $client->id = $id;
                $client->status = 1;
                $client->created_by = Auth::user()->id;
            }

            $client->name = $request->name;
            $client->slug = $this->stringToSlug($request->name);
            $client->stocks = $request->stocks;

            if ($client->save()) {
                return response()->json(
                    [
                        'success' => true,
                        'data' => ['id' => $id],
                        'message' => 'Section saved.',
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
        $section = Section::findorFail($request->id);
        return view('section.show', compact('section'));
    }

    public function edit(Request $request)
    {
        $stocks = Stock::with('model:id,name')
                    ->select('id', 'title_image', 'model_id')
                    ->orderBy('created_at', 'desc')
                    ->get();
        $data = Section::findorFail($request->id);
        return view('section.create', compact('data', 'stocks'));
    }

    public function destroy($id)
    {
        $data = Section::findorFail($id);

        if ($data->delete()) {
            return response()->json(
                [
                    'success' => true,
                    'message' => 'Section Deleted Successfully',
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

    protected function stringToSlug($string) {
        // Convert the string to lowercase
        $slug = strtolower($string);

        // Remove any non-alphanumeric characters (except spaces)
        $slug = preg_replace('/[^a-z0-9\s]/', '', $slug);

        // Replace spaces with underscores
        $slug = preg_replace('/\s+/', '_', $slug);

        return $slug;
    }
}
