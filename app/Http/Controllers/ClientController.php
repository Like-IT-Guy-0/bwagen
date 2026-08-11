<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\User;
use App\Http\Requests\ClientStoreRequest;
use App\Models\Role;
use Hash, File, Auth;

class ClientController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:client-list', ['only' => ['index']]);
        $this->middleware('permission:client-show', ['only' => ['show']]);
        $this->middleware('permission:client-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:client-edit', ['only' => ['edit']]);
        $this->middleware('permission:client-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $clients = Client::OrderBy('id', 'DESC')->latest()->paginate(10);
        return view('clients.index', compact('clients'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(ClientStoreRequest $request)
    {
        $id = '';
        $client = '';

        try {
            if ($request->id != '') {
                $client = Client::findorFail($request->id);
                $id = $client->id;
                $client->updated_by = Auth::user()->id;

                $user = User::findorFail($client->user_id);
                $user->name = $request->name;
                $user->email = $request->email;
                $user->contact = $request->contact;
                $user->save();
            } else {
                $client = new Client();
                $client->id = $id;
                $client->status = 1;
                $client->created_by = Auth::user()->id;

                $input = $request->all();
                $input['password'] = Hash::make('123456789**');
                $input['user_role'] = 'Client';
                $input['created_by'] = Auth::user()->id;

                if ($user = User::create($input)) {
                    $user->assignRole(['Client']);
                    $client->user_id = $user->id;
                }
            }

            $path = 'files/clients/logo';

            if (!File::exists($path)) {
                File::makeDirectory($path, 0755, true, true);
            }

            $name = rand() . '-' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', trim($request->logo->getClientOriginalName()));
            $file = $request->logo->move($path, $name);

            // $imageName = str_replace(' ', '_', $request->name) . '.' . $request->logo->extension();

            if ($file) {
                $client->client_id = generateUniqueCodeNumber(Client::class, 'client_id');
                $client->company_name = $request->company_name;
                $client->office_address = $request->office_address;
                $client->logo = $path . '/' . $name;
            }

            if ($client->save()) {
                return response()->json(
                    [
                        'success' => true,
                        'data' => ['id' => $id],
                        'message' => 'Client saved.',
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
        $client = Client::findorFail($request->id);
        return view('clients.show', compact('client'));
    }

    public function edit(Request $request)
    {
        $data = Client::findorFail($request->id);
        return view('clients.create', compact('data'));
    }

    public function destroy($id)
    {
        $data = Client::findorFail($id);

        if ($data->delete()) {
            return response()->json(
                [
                    'success' => true,
                    'message' => 'Client Deleted Successfully',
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
