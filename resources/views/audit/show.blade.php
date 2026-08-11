@extends('layouts.app')


@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Audit</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    <a class="btn btn-info" href="{{ url('audit-report') }}"> Back</a>
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Audit Details</li>
                        <li class="breadcrumb-item active">Audit</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="form-group">
                        <strong>User Type</strong>
                        {{ isset($data->user_type) ? str_replace("App\Models\\", '', $data->user_type) : '-' }}
                    </div>
                    <div class="form-group">
                        <strong>User</strong>
                        {{ isset($data->user_id) ?getUserName($data->user_id) : '-' }}
                    </div>
                    <div class="form-group">
                        <strong>Event</strong>
                        {{ isset($data->event) ? strtoupper($data->event) : '-' }}
                    </div>
                    <div class="form-group">
                        <strong>Auditable Type</strong>
                        {{ isset($data->auditable_type) ? str_replace("App\Models\\", '', $data->auditable_type) : '-' }}
                    </div>
                    <div class="form-group">
                        <strong>Auditable Id</strong>
                        {{ isset($data->auditable_id) ? $data->auditable_id : '-' }}
                    </div>
                    <div class="form-group">
                        <strong>Old Values</strong>
                        @isset($data->old_values)
                            @php
                                $data->old_values = $data->old_values ? json_decode($data->old_values) : [];
                            @endphp
                            <div class="table-responsive">
                                <table class="table table-primary">
                                    <tbody>
                                        @foreach ($data->old_values as $key => $nvalue)
                                            <tr>
                                                @if($key == "created_by" || $key == "updated_by" || $key == "deleted_by" || $key == "user_id")
                                                    <td>{{str_replace("_"," ",ucwords($key))}}</td>
                                                    <td>{{getUserName($nvalue)}}</td>
                                                @else
                                                    <td>{{str_replace("_"," ",ucwords($key))}}</td>
                                                    <td>{{$nvalue}}</td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endisset
                    </div>
                    <div class="form-group">
                        <strong>New Values</strong>
                        @isset($data->new_values)
                            @php
                                $data->new_values = $data->new_values ? json_decode($data->new_values) : [];
                            @endphp
                            <div class="table-responsive">
                                <table class="table table-primary">
                                    <tbody>
                                        @foreach ($data->new_values as $key => $nvalue)
                                            <tr>
                                                @if($key == "created_by" || $key == "updated_by" || $key == "deleted_by" || $key == "user_id")
                                                    <td>{{str_replace("_"," ",ucwords($key))}}</td>
                                                    <td>{{getUserName($nvalue)}}</td>
                                                @else
                                                    <td>{{str_replace("_"," ",ucwords($key))}}</td>
                                                    <td>{{$nvalue}}</td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endisset
                    </div>
                    <div class="form-group">
                        <strong>Url</strong>
                        {{ isset($data->url) ? $data->url : '-' }}
                    </div>
                    <div class="form-group">
                        <strong>Ip Address</strong>
                        {{ isset($data->ip_address) ? $data->ip_address : '-' }}
                    </div>
                    <div class="form-group">
                        <strong>User Agent</strong>
                        {{ isset($data->user_agent) ? $data->user_agent : '-' }}
                    </div>
                    <div class="form-group">
                        <strong>Tags</strong>
                        {{ isset($data->tags) ? $data->tags : '-' }}
                    </div>
                    <div class="form-group">
                        <strong>Created Date</strong>
                        {{ isset($data->created_at) ? $data->created_at : '-' }}
                    </div>
                    <div class="form-group">
                        <strong>Updated Date</strong>
                        {{ isset($data->updated_at) ? $data->updated_at : '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
