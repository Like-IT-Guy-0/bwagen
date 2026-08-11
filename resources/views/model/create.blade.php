@extends('layouts.app')

@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Model</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    <a class="btn btn-info" href="{{ url('model') }}"> Back</a>
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Add Model</li>
                        <li class="breadcrumb-item active">Model</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <form acti on=""
 class="section_form_css" id="model_form">
        <input type="hidden" name="id" id="id" value="{{ isset($data->id) ? $data->id : '' }}">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Make:</strong>
                    <select class="form-control select2bs4" id="make_id" name="make_id">
                        <option value="">Select</option>
                        @isset($makes)
                            @foreach($makes as $value)
                                <option value="{{$value->id}}" @isset($data->make_id) {{ $data->make_id == $value->id ? "selected" : "" }} @endisset>{{ $value->name}}</option>
                            @endforeach
                        @endisset
                    </select>
                </div>

                <div class="form-group">
                    <strong>Name:</strong>
                    <input class="form-control" type="text" id="name" name="name"
                        value="@isset($data->name) {{ $data->name }} @endisset">
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12 text-left">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>
    </form>
@endsection

@push('page-scripts')
    <script>
        //Submit Form
        $("#model_form").validate({
            errorElement: 'span',
            rules: {
                name: {
                    required: true,
                    maxlength: 100,
                },
                make_id: {
                    required: true,
                    maxlength: 200,
                },
            },
            messages: {},
            submitHandler: function(form) {
                $('#processing-spinner').show();
                var form_id = "model_form";
                var form_data = getAllFieldsInFormDataFormat(form_id);
                form_data.append("id", $("#id").val());

                axios.post(
                    "{{ url('model/store') }}",
                    form_data
                ).then(function(response) {
                    const obj = response.data;
                    if (obj.success == true) {
                        $('#processing-spinner').hide();
                        successSweetAlert(obj.message);
                        $("#id").val(obj.data.id);
                        setTimeout(function() {
                            window.location.href = "{{ url('model') }}"
                        }, 1000);
                    } else {
                        somethingWentWrongSweetAlert(obj.message);
                        $('#processing-spinner').hide();
                    }
                })
                .catch(function(error) {
                    $('#processing-spinner').hide();
                    console.log(error);
                    somethingWentWrongSweetAlert(JSON.stringify(error.response.data.errors));
                });
            }
        });
    </script>
@endpush
