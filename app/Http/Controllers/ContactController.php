<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ContactForm;
use App\Models\User;
use App\Models\Role;
use Hash, File, Auth;

class ContactController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:contact-list', ['only' => ['index']]);
        $this->middleware('permission:contact-show', ['only' => ['show']]);
        $this->middleware('permission:contact-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $data = ContactForm::OrderBy('created_at', 'DESC')->get();
        return view('contact.index', compact('data'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function show(Request $request)
    {
        $data = ContactForm::findorFail($request->id);
        return view('contact.show', compact('data'));
    }

    public function destroy($id)
    {
        $data = ContactForm::findorFail($id);

        if ($data->delete()) {
            return response()->json(
                [
                    'success' => true,
                    'message' => 'Contact Form Deleted Successfully',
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
