@extends('layouts.app')

@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Blog Category</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    @can('blog-category-create')
                        <a class="btn btn-danger" href="{{ url('blog-category/create') }}">
                            <i class="fas fa-plus mr-2"></i>
                            Create
                        </a>
                    @endcan
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Blog Category Listing</li>
                        <li class="breadcrumb-item active">Blog Category</li>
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
                            <th>Name</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th width="280px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $key => $value)
                            <tr id="row_{{ $key }}">
                                <td>{{ ++$key }}</td>
                                <td>
                                    {{ $value->name }}
                                </td>
                                <td>{{ $data->deleted_at ?? 'Active' }}</td>
                                <td>{{ isset($data->user->name) ? $data->user->name : "-" }}</td>
                                <td>
                                    <ul class="list-inline">
                                        @can('blog-category-edit')
                                            <li class="list-inline-item">
                                                <a href="{{ url('blog-category/edit', $value->id) }}">
                                                    <img src="{{ asset('viewly_assets/dist/img/pencil.png') }}" />
                                                </a>
                                            </li>
                                        @endcan

                                        @can('blog-category-show')
                                            <li class="list-inline-item">
                                                <a href="{{ url('blog-category/show', $value->id) }}">
                                                    <img src="{{ asset('viewly_assets/dist/img/eye.png') }}" />
                                                </a>
                                            </li>
                                        @endcan

                                        @can('blog-category-delete')
                                            @php
                                                $deleteBtn = url('blog-category/destroy', $value->id);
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
