@extends('layouts.app')


@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Blog</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    <a class="btn btn-info" href="{{ url('blog') }}"> Back</a>
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Blog Details</li>
                        <li class="breadcrumb-item active">Blog</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <div class="card">
        <div class="card-header">
            <h3>Details</h3>
        </div>
        <div class="card-body">
            <div class="row">
                @if (isset($data->image) && $data->image)
                    <div class="col-md-12">
                        <img src="{{ asset('uploads/blog/images/' . $data->image) }}" alt="{{ $data->image }}" width="100%"/>
                    </div>
                @endif

                <div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="form-group">
                        <br>
                        <strong>Title:</strong>
                        {{ ucwords($data->title) }}
                    </div>

                    <div class="form-group">
                        <strong>Category:</strong>
                        {{ $data->category->name }}
                    </div>

                    <div class="form-group">
                        <strong>Content:</strong>
                        {!! $data->content !!}
                    </div>

                    <hr>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Comments</h3>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($data->comments as $key => $value)
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <strong>Name:</strong>
                            {{ ucwords($value->name) }}
                        </div>

                        <div class="form-group">
                            <strong>Date:</strong>
                            {{ $value->created_at->format('d-M-Y H:i:s') }}
                        </div>

                        <div class="form-group">
                            <strong>Message:</strong>
                            {!! $value->content !!}
                        </div>
                        <hr>
                    </div>
                @endforeach

                @if(count($data->comments) == 0)
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <h4 class="text-center text-danger">No Comments Yet</h4>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
