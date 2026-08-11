@extends('layouts.app')


@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Package</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    <a class="btn btn-info" href="{{ url('package') }}"> Back</a>
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Package Details</li>
                        <li class="breadcrumb-item active">Package</li>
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
                        <strong>Make:</strong>
                        {{ isset($data->make->name) ? $data->make->name : '-' }}
                    </div>
                    <div class="form-group">
                        <strong>Model:</strong>
                        {{ isset($data->model->name) ? $data->model->name : '-' }}
                    </div>
                    <div class="form-group">
                        <strong>Name:</strong>
                        {{ $data->name }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
