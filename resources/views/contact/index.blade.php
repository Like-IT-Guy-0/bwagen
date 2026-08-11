@extends('layouts.app')


@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Contact Form</h1>
                </div>

                <div class="col-4 pull-right text-right">
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Contact Form</li>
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
                            <th>Name</th>
                            <th>Make</th>
                            <th>Model</th>
                            <th>Package</th>
                            <th>Date</th>
                            <th width="280px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $key => $value)
                            <tr id="row_{{ $key }}">
                                <td>{{ ++$i }}</td>
                                <td>
                                    {{ ucwords($value->name) }}
                                </td>
                                <td>{{ strtoupper($value->make_id) }}</td>
                                <td>{{ strtoupper($value->model_id) }}</td>
                                <td>{{ strtoupper($value->package_id) }}</td>
                                <td>{{ $value->created_at->format('d-M-Y H:i:s') }}</td>
                                <td>
                                    <ul class="list-inline">

                                        @can('contact-show')
                                            <li class="list-inline-item">
                                                <a href="{{ url('contact/show', $value->id) }}">
                                                    <img src="{{ asset('viewly_assets/dist/img/eye.png') }}" />
                                                </a>
                                            </li>
                                        @endcan

                                        @can('contact-delete')
                                            @php
                                                $deleteBtn = url('contact/destroy', $value->id);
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
                            <th>Make</th>
                            <th>Model</th>
                            <th>Package</th>
                            <th>Date</th>
                            <th width="280px;">Action</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
