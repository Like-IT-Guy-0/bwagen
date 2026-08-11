<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\{
    BlogCategory,
    Blog,
    BlogComments,
    User,
};
use App\Http\Requests\MakeStoreRequest;
use App\Models\Role;
use Hash, File, Auth, Image;

class BlogCategoryController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:blog-category-list', ['only' => ['index']]);
        $this->middleware('permission:blog-category-show', ['only' => ['show']]);
        $this->middleware('permission:blog-category-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:blog-category-edit', ['only' => ['edit']]);
        $this->middleware('permission:blog-category-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $categories = BlogCategory::OrderBy('created_at', 'DESC')->get();
        return view('blogcategory.index', compact('categories'));
    }

    public function create()
    {
        return view('blogcategory.create');
    }

    public function store(Request $request)
    {
        $id = '';
        $blog = '';

        try {
            if ($request->id != '') {
                $blog = BlogCategory::findorFail($request->id);
                $id = $blog->id;
                $blog->updated_by = Auth::user()->id;
            } else {
                $blog = new BlogCategory();
                $blog->id = $id;
                $blog->status = 1;
                $blog->created_by = Auth::user()->id;
            }

            $blog->name = $request->name;
            $blog->description = $request->description;

            if ($blog->save()) {
                return response()->json(
                    [
                        'success' => true,
                        'data' => ['id' => $id],
                        'message' => 'Blog Category saved.',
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
        $data = BlogCategory::findorFail($request->id);
        return view('blogcategory.show', compact('data'));
    }

    public function edit(Request $request)
    {
        $data = BlogCategory::findorFail($request->id);
        return view('blogcategory.create', compact('data'));
    }

    public function destroy($id)
    {
        $data = BlogCategory::findorFail($id);

        if ($data->delete()) {
            return response()->json(
                [
                    'success' => true,
                    'message' => 'Blog Category Deleted Successfully',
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
