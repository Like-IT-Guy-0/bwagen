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

class BlogController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:blog-list', ['only' => ['index']]);
        $this->middleware('permission:blog-show', ['only' => ['show']]);
        $this->middleware('permission:blog-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:blog-edit', ['only' => ['edit']]);
        $this->middleware('permission:blog-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $blogs = Blog::OrderBy('created_at', 'DESC')->get();
        return view('blog.index', compact('blogs'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        $categories = BlogCategory::where('status', 1)->get();
        return view('blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $id = '';
        $blog = '';

        try {
            if ($request->id != '') {
                $blog = Blog::findorFail($request->id);
                $id = $blog->id;
                $blog->updated_by = Auth::user()->id;
            } else {
                $blog = new Blog();
                $blog->id = $id;
                $blog->status = 1;
                $blog->created_by = Auth::user()->id;
            }

            $blog->category_id = $request->category_id;
            $blog->title = $request->title;
            $blog->slug = strtolower(str_replace(' ', '-',$request->title));
            $blog->content = $request->content;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = 'title_' . time() . '_' . rand(6,6) . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', trim($image->getClientOriginalName()));

                // Compress and save the image
                $imagePath = public_path('uploads/blog/images/' . $filename);
                $img = Image::make($image->getRealPath());
                $img->resize(880, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->save($imagePath, 65); // Save with 65% quality
                $blog->image = $filename;
            }

            if ($blog->save()) {
                return response()->json(
                    [
                        'success' => true,
                        'data' => ['id' => $id],
                        'message' => 'Blog saved.',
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
        $data = Blog::findorFail($request->id);
        return view('blog.show', compact('data'));
    }

    public function edit(Request $request)
    {
        $categories = BlogCategory::where('status', 1)->get();
        $data = Blog::findorFail($request->id);
        return view('blog.create', compact('data', 'categories'));
    }

    public function destroy($id)
    {
        $data = Blog::findorFail($id);
        $title_image = $data->image;

        if ($data->delete()) {
            $filePath = public_path('uploads/blog/images/'.$title_image); // or any path to the file
            if (file_exists($filePath)) {
                unlink($filePath); // Delete the file
            }

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Blog Deleted Successfully',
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
