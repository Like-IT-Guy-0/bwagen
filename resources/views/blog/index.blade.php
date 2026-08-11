@extends('layouts.app')


@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Blog</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    @can('blog-create')
                        <a class="btn btn-danger" href="{{ url('blog/create') }}">
                            <i class="fas fa-plus mr-2"></i>
                            Create
                        </a>
                    @endcan
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Blog Listing</li>
                        <li class="breadcrumb-item active">Blog</li>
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
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th width="280px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($blogs as $key => $value)
                            <tr id="row_{{ $key }}">
                                <td>{{ ++$key }}</td>
                                <td>
                                    @if(isset($value->image) && $value->image)
                                        <img src="{{asset('uploads/blog/images/'.$value->image)}}" width="50px" alt="{{$value->image}}">
                                    @endif
                                    {{ $value->title }}
                                </td>
                                <td>{{ $value->category->name }}</td>
                                <td>{{ $data->deleted_at ?? 'Active' }}</td>
                                <td>{{ isset($data->user->name) ? $data->user->name : "-" }}</td>
                                <td>
                                    <ul class="list-inline">
                                        @can('blog-edit')
                                            <li class="list-inline-item">
                                                <a href="{{ url('blog/edit', $value->id) }}">
                                                    <img src="{{ asset('viewly_assets/dist/img/pencil.png') }}" />
                                                </a>
                                            </li>
                                        @endcan

                                        @can('blog-show')
                                            <li class="list-inline-item">
                                                <a href="{{ url('blog/show', $value->id) }}">
                                                    <img src="{{ asset('viewly_assets/dist/img/eye.png') }}" />
                                                </a>
                                            </li>
                                        @endcan

                                        @can('blog-delete')
                                            @php
                                                $deleteBtn = url('blog/destroy', $value->id);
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
                            <th>Title</th>
                            <th>Category</th>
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
