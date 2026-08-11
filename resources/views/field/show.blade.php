@extends('layouts.app')


@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Field Slug</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    <a class="btn btn-info" href="{{ url('field') }}"> Back</a>
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Field Slug Details</li>
                        <li class="breadcrumb-item active">Field Slug</li>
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
                        <strong>Category:</strong>
                        @php
                            $categories = config('global.category');
                        @endphp
                        @if(array_key_exists($data->field, $categories))
                            {{ $categories[$data->field] }}
                        @else
                            {{$data->field}}
                        @endif
                        <strong>Value:</strong>
                        {{ $data->value }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
