@extends('layouts.app')


@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Field Slug</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    @can('field-create')
                        <a class="btn btn-danger" href="{{ url('field/create') }}">
                            <i class="fas fa-plus mr-2"></i>
                            Create
                        </a>
                    @endcan
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Field Slug</li>
                        <li class="breadcrumb-item active">Listing</li>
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
                            <th>Category</th>
                            <th>Value</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th width="280px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $key => $value)
                            <tr id="row_{{ $key }}">
                                <td>{{ ++$i }}</td>
                                <td>
                                    @php
                                        $categories = config('global.category');
                                    @endphp
                                    @if(array_key_exists($value->field, $categories))
                                        {{ $categories[$value->field] }}
                                    @else
                                        {{$value->field}}
                                    @endif
                                </td>
                                <td>{{ strtoupper($value->value) }}</td>
                                <td>{{ $value->deleted_at ?? 'Active' }}</td>
                                <td>{{ isset($value->user->name) ? $value->user->name : "-" }}</td>
                                <td>
                                    <ul class="list-inline">
                                        @can('field-edit')
                                            <li class="list-inline-item">
                                                <a href="{{ url('field/edit', $value->id) }}">
                                                    <img src="{{ asset('viewly_assets/dist/img/pencil.png') }}" />
                                                </a>
                                            </li>
                                        @endcan

                                        @can('field-show')
                                            <li class="list-inline-item">
                                                <a href="{{ url('field/show', $value->id) }}">
                                                    <img src="{{ asset('viewly_assets/dist/img/eye.png') }}" />
                                                </a>
                                            </li>
                                        @endcan

                                        @can('field-delete')
                                            @php
                                                $deleteBtn = url('field/destroy', $value->id);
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
                            <th>Category</th>
                            <th>Value</th>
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
