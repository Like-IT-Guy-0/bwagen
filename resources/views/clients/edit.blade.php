@extends('layouts.app')


@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Edit Client</h2>
            </div>
            <div class="pull-right text-right m-2">
                <a class="btn btn-info btn-sm" href="{{ route('client.index') }}"> Back</a>
            </div>
        </div>
    </div>


    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{ route('client.update',$client->id) }}" method="POST">
    	@csrf
        @method('PUT')


         <div class="row">
		    <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Name:</strong>
                    {!! Form::text('name', $client->user->name, array('placeholder' => 'Name','class' => 'form-control')) !!}
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Email:</strong>
                    {!! Form::text('email', $client->user->email, array('placeholder' => 'Email','class' => 'form-control')) !!}
                </div>
            </div>


            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Contact:</strong>
                    {!! Form::text('contact', $client->user->contact, array('placeholder' => 'Contact','class' => 'form-control')) !!}
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Company Name:</strong>
                    {!! Form::text('company_name', $client->company_name, array('placeholder' => 'Company Name','class' => 'form-control')) !!}
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Office Address:</strong>
                    {!! Form::text('office_address', $client->office_address, array('placeholder' => 'Office Address','class' => 'form-control')) !!}
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Logo:</strong>
                    {!! Form::file('logo', null, array('placeholder' => 'Logo','class' => 'form-control')) !!}

                    <a href="{{ asset($client->logo) }}" target="_blank" rel="noopener noreferrer"><img src="{{ asset($client->logo) }}" alt="{{ $client->company_name }} Logo" class="img-thumbnail"></a>

                </div>
            </div>



		    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
		      <button type="submit" class="btn btn-info btn-sm">Submit</button>
		    </div>
		</div>
    </form>

@endsection
