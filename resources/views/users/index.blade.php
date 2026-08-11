@extends('layouts.app')


@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Users Management</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    @can('user-create')
                        <a class="btn btn-danger" href="{{ url('users/create') }}">
                            <i class="fas fa-plus mr-2"></i>
                            Create
                        </a>
                    @endcan
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Users Listing</li>
                        <li class="breadcrumb-item active">Users</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>


    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            <p>{{ $message }}</p>
        </div>
    @endif


    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered datatable_listing">
                    <thead>
                        <tr>
                            <th>Sr#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Username</th>
                            <th>Contact</th>
                            <th>Roles</th>
                            <th>Status</th>
                            <th width="280px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $key => $user)
                            <tr>
                                <td>{{ ++$i }}</td>
                                <td>
                                    @if(isset($user->pic) && $user->pic)
                                        <img src="{{asset('uploads/user/images/'.$user->pic)}}" width="50px" alt="{{$user->pic}}">
                                    @endif
                                    {{ $user->name }}
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->user_name }}</td>
                                <td>{{ $user->contact }}</td>
                                <td>
                                    @if (!empty($user->getRoleNames()))
                                        @foreach ($user->getRoleNames() as $v)
                                            <label class="badge badge-success">{{ $v }}</label>
                                        @endforeach
                                    @endif
                                </td>
                                <td>{{ $user->deleted_at ?? 'Active' }}</td>
                                <td>
                                    @can('user-show')
                                        <a class="btn btn-info btn-sm" href="{{ route('users.show', $user->id) }}">Show</a>
                                    @endcan
                                    @can('user-edit')
                                        <a class="btn btn-info btn-sm" href="{{ route('users.edit', $user->id) }}">Edit</a>
                                    @endcan
                                    @can('user-delete')
                                        {!! Form::open(['method' => 'DELETE', 'route' => ['users.destroy', $user->id], 'style' => 'display:inline']) !!}
                                        {!! Form::submit('Delete', ['class' => 'btn btn-danger btn-sm']) !!}
                                        {!! Form::close() !!}
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    {!! $users->render() !!}
@endsection
