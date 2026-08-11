@extends('layouts.app')


@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Client</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    @can('client-create')
                        <a class="btn btn-danger" href="{{ url('client/create') }}">
                            <i class="fas fa-plus mr-2"></i>
                            Create
                        </a>
                    @endcan
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Client Listing</li>
                        <li class="breadcrumb-item active">Client</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover datatable_listing">
                    <thead>
                        <tr>
                            <th>Sr#</th>
                            <th>Client ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th width="280px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($clients as $key => $clients)
                            <tr id="row_{{ $key }}">
                                <td>{{ ++$i }}</td>
                                <td>{{ $clients->client_id }}</td>
                                <td>{{ $clients->user->name }}</td>
                                <td>{{ $clients->user->email }}</td>
                                <td>{{ $clients->deleted_at ?? 'Active' }}</td>
                                <td>
                                    <ul class="list-inline">
                                        @can('client-edit')
                                            <li class="list-inline-item">
                                                <a href="{{ url('client/edit', $clients->id) }}">
                                                    <img src="{{ asset('viewly_assets/dist/img/pencil.png') }}" />
                                                </a>
                                            </li>
                                        @endcan

                                        @can('client-show')
                                            <li class="list-inline-item">
                                                <a href="{{ url('client/show', $clients->id) }}">
                                                    <img src="{{ asset('viewly_assets/dist/img/eye.png') }}" />
                                                </a>
                                            </li>
                                        @endcan

                                        @can('client-delete')
                                            @php
                                                $deleteBtn = url('client/destroy', $clients->id);
                                            @endphp
                                            <li class="list-inline-item">
                                                <a href="#"
                                                    onclick="deleteByAxios('row_{{ $key }}', '{{ $deleteBtn }}')">
                                                    <img src="{{ asset('viewly_assets/dist/img/trash.png') }}" />
                                                </a>
                                            </li>
                                        @endcan
                                    </ul>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Sr#</th>
                            <th>Client ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th width="280px;">Action</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
