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
                        <li class="breadcrumb-item">Add Field Slug</li>
                        <li class="breadcrumb-item active">Field Slug</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <form acti on=""
 class="section_form_css" id="field_form">
        <input type="hidden" name="id" id="id" value="{{ isset($data->id) ? $data->id : '' }}">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Category:</strong>
                    <select class="form-control select2bs4" id="field" name="field">
                        @foreach(config('global.category') as $key => $value)
                            <option value="{{$key}}" @isset($data->field) {{ $data->field == $key ? "selected" : "" }} @endisset>{{ $value }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <strong>Value:</strong>
                    <input class="form-control" type="text" id="value" name="value"
                        value="@isset($data->value) {{ $data->value }} @endisset">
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
        $("#field_form").validate({
            errorElement: 'span',
            rules: {
                field: {
                    required: true,
                    maxlength: 100,
                },
                value: {
                    required: true,
                    maxlength: 100,
                },
            },
            messages: {},
            submitHandler: function(form) {
                $('#processing-spinner').show();
                var form_id = "field_form";
                var form_data = getAllFieldsInFormDataFormat(form_id);
                form_data.append("id", $("#id").val());

                axios.post(
                    "{{ url('field/store') }}",
                    form_data
                ).then(function(response) {
                    const obj = response.data;
                    if (obj.success == true) {
                        $('#processing-spinner').hide();
                        successSweetAlert(obj.message);
                        $("#id").val(obj.data.id);
                        setTimeout(function() {
                            location.reload();
                            // window.location.href = "{{ url('field') }}"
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
