@extends('layouts.app')


@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Make</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    <a class="btn btn-info" href="{{ url('make') }}"> Back</a>
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Make Details</li>
                        <li class="breadcrumb-item active">Make</li>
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
                        <strong>Name:</strong>
                        {{ $data->name }}
                    </div>
                    @if (isset($data->logo) && $data->logo)
                        <strong>Logo</strong>
                        <img src="{{ asset('uploads/make/images/' . $data->logo) }}" alt="{{ $data->logo }}">
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
