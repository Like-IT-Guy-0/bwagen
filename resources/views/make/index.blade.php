@extends('layouts.app')


@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Make</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    @can('make-create')
                        <a class="btn btn-danger" href="{{ url('make/create') }}">
                            <i class="fas fa-plus mr-2"></i>
                            Create
                        </a>
                    @endcan
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Make Listing</li>
                        <li class="breadcrumb-item active">Make</li>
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
                        @foreach ($makes as $key => $value)
                            <tr id="row_{{ $key }}">
                                <td>{{ ++$i }}</td>
                                <td>
                                    @if(isset($value->logo) && $value->logo)
                                        <img src="{{asset('uploads/make/images/'.$value->logo)}}" width="50px" alt="{{$value->logo}}">
                                    @endif
                                    {{ $value->name }}
                                </td>
                                <td>{{ $value->deleted_at ?? 'Active' }}</td>
                                <td>{{ isset($data->user->name) ? $data->user->name : "-" }}</td>
                                <td>
                                    <ul class="list-inline">
                                        @can('make-edit')
                                            <li class="list-inline-item">
                                                <a href="{{ url('make/edit', $value->id) }}">
                                                    <img src="{{ asset('viewly_assets/dist/img/pencil.png') }}" />
                                                </a>
                                            </li>
                                        @endcan

                                        @can('make-show')
                                            <li class="list-inline-item">
                                                <a href="{{ url('make/show', $value->id) }}">
                                                    <img src="{{ asset('viewly_assets/dist/img/eye.png') }}" />
                                                </a>
                                            </li>
                                        @endcan

                                        @can('make-delete')
                                            @php
                                                $deleteBtn = url('make/destroy', $value->id);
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
