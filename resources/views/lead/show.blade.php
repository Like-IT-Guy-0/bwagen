@extends('layouts.app')


@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Lead Form</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    <a class="btn btn-info" href="{{ url('lead') }}"> Back</a>
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Lead Form </li>
                        <li class="breadcrumb-item active">Details</li>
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
                        <strong>Name: </strong> {{$data->name}} <br>
                        <strong>Email: </strong> {{$data->email}} <br>
                        <strong>Destination Country: </strong> {{$data->destination_country}} <br>
                        <strong>Destination Port: </strong> {{$data->destination_port}} <br>
                        <strong>City: </strong> {{$data->city}} <br>
                        <strong>Address: </strong> {{$data->address}} <br>
                        <strong>Contact#: </strong> {{$data->phone}} <br>
                        <strong>Date: </strong> {{ $data->created_at->format('d-M-Y H:i:s') }} <br>
                        <strong>Comments: </strong>
                        <hr>
                        {!! $data->comments !!} <br>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
