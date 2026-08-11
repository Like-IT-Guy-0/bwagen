@extends('layouts.app')


@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Audit Report</h1>
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Audit</li>
                        <li class="breadcrumb-item active">Audit Report</li>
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
                            <th>User</th>
                            <th>Ip</th>
                            <th>Event</th>
                            <th>Model</th>
                            <th>Page</th>
                            <th>Date</th>
                            <th width="280px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $key => $data)
                            <tr id="row_{{ $key }}">
                                <td>{{ ++$i }}</td>
                                <td>{{ ($data->user_id) ? getUserName($data->user_id) : "-" }}</td>
                                <td>{{ $data->ip_address }}</td>
                                <td>{{ strtoupper($data->event) }}</td>
                                <td>{{ str_replace("App\Models\\", '', $data->auditable_type) }}</td>
                                <td>{!! $data->url ? '<a href="' . e($data->url) . '" target="_blank">' . e($data->url) . '</a>' : '-' !!}</td>
                                <td>{{ \Carbon\Carbon::parse($data->created_at)->format('d-M-Y H:i:s') }}</td>
                                <td>
                                    <ul class="list-inline">
                                        <li class="list-inline-item">
                                            <a href="{{ url('audit-details', $data->id) }}">
                                                <img src="{{ asset('viewly_assets/dist/img/eye.png') }}" />
                                            </a>
                                        </li>
                                    </ul>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Sr#</th>
                            <th>User</th>
                            <th>Ip</th>
                            <th>Event</th>
                            <th>Model</th>
                            <th>Page</th>
                            <th>Date</th>
                            <th width="280px;">Action</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
