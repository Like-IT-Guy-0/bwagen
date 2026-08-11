@extends('layouts.app')


@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Package</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    @can('package-create')
                        <a class="btn btn-danger" href="{{ url('package/create') }}">
                            <i class="fas fa-plus mr-2"></i>
                            Create
                        </a>
                    @endcan
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Package Listing</li>
                        <li class="breadcrumb-item active">Package</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <div id="datatable-buttons">
                    <!-- Buttons will be placed here -->
                </div>
                <table class="table table-bordered table-hover datatable_listing">
                    <thead>
                        <tr>
                            <th>Sr#</th>
                            <th>Make</th>
                            <th>Model</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th width="280px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $key => $data)
                            <tr id="row_{{ $key }}">
                                <td>{{ ++$i }}</td>
                                <td>{{ isset($data->make->name) ? $data->make->name : "-" }}</td>
                                <td>{{ isset($data->model->name) ? $data->model->name : "-" }}</td>
                                <td>{{ $data->name }}</td>
                                <td>{{ $data->deleted_at ?? 'Active' }}</td>
                                <td>{{ isset($data->user->name) ? $data->user->name : "-" }}</td>
                                <td>
                                    <ul class="list-inline">
                                        @can('package-edit')
                                            <li class="list-inline-item">
                                                <a href="{{ url('package/edit', $data->id) }}">
                                                    <img src="{{ asset('viewly_assets/dist/img/pencil.png') }}" />
                                                </a>
                                            </li>
                                        @endcan

                                        @can('package-show')
                                            <li class="list-inline-item">
                                                <a href="{{ url('package/show', $data->id) }}">
                                                    <img src="{{ asset('viewly_assets/dist/img/eye.png') }}" />
                                                </a>
                                            </li>
                                        @endcan

                                        @can('package-delete')
                                            @php
                                                $deleteBtn = url('package/destroy', $data->id);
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
                            <th>Make</th>
                            <th>Model</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th width="280px;">Action</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
