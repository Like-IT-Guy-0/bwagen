<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Make;
use App\Models\User;
use App\Http\Requests\MakeStoreRequest;
use App\Models\Role;
use Hash, File, Auth, Image;

class MakeController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:make-list', ['only' => ['index']]);
        $this->middleware('permission:make-show', ['only' => ['show']]);
        $this->middleware('permission:make-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:make-edit', ['only' => ['edit']]);
        $this->middleware('permission:make-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $makes = Make::OrderBy('created_at', 'DESC')->get();
        return view('make.index', compact('makes'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        return view('make.create');
    }

    public function store(MakeStoreRequest $request)
    {
        $id = '';
        $client = '';

        try {
            if ($request->id != '') {
                $client = Make::findorFail($request->id);
                $id = $client->id;
                $client->updated_by = Auth::user()->id;
            } else {
                $client = new Make();
                $client->id = $id;
                $client->status = 1;
                $client->created_by = Auth::user()->id;
            }

            $client->name = $request->name;
            if ($request->hasFile('title_image')) {
                $image = $request->file('title_image');
                $filename = 'title_' . time() . '_' . rand(6,6) . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', trim($image->getClientOriginalName()));

                // Compress and save the image
                $imagePath = public_path('uploads/make/images/' . $filename);
                $img = Image::make($image->getRealPath());
                $img->resize(120, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->save($imagePath, 65); // Save with 75% quality
                $client->logo = $filename;
            }

            if ($client->save()) {
                return response()->json(
                    [
                        'success' => true,
                        'data' => ['id' => $id],
                        'message' => 'Make saved.',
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
        $data = Make::findorFail($request->id);
        return view('make.show', compact('data'));
    }

    public function edit(Request $request)
    {
        $data = Make::findorFail($request->id);
        return view('make.create', compact('data'));
    }

    public function destroy($id)
    {
        $data = Make::findorFail($id);
        $title_image = $data->logo;

        if ($data->delete()) {
            $filePath = public_path('uploads/make/images/'.$title_image); // or any path to the file
            if (file_exists($filePath)) {
                unlink($filePath); // Delete the file
            }

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Make Deleted Successfully',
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
