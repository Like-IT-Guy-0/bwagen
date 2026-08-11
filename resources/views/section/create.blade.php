@extends('layouts.app')

@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Section</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    <a class="btn btn-info" href="{{ url('section') }}"> Back</a>
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Add Section</li>
                        <li class="breadcrumb-item active">Section</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <form acti on="" class="section_form_css" id="section_form">
        <input type="hidden" name="id" id="id" value="{{ isset($data->id) ? $data->id : '' }}">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Name:</strong>
                    <input class="form-control" type="text" id="name" name="name"
                        value="@isset($data->name) {{ $data->name }} @endisset">
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Stocks</strong>
                    <select class="form-control select2bs4" id="stocks" name="stocks" multiple>
                        <option value="">Select</option>
                        @isset($stocks)
                            @php
                                $saved_stocks = isset($data->stocks) && $data->stocks != '' ? explode(",", $data->stocks) : [];
                            @endphp
                            @foreach ($stocks as $value)
                                <option
                                    data-image="{{ isset($value->title_image) ? asset('uploads/stock/images/' . $value->title_image) : '' }}"
                                    value="{{ $value->id }}"
                                    @isset($data->stocks) {{ in_array($value->id, $saved_stocks) ? 'selected' : '' }} @endisset>
                                    {{ $value->model->name }}
                                </option>
                            @endforeach
                        @endisset
                    </select>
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
        $("#section_form").validate({
            errorElement: 'span',
            rules: {
                name: {
                    required: true,
                    maxlength: 100,
                },
                stocks: {
                    required: true,
                },
            },
            messages: {},
            submitHandler: function(form) {
                $('#processing-spinner').show();
                var form_id = "section_form";
                var form_data = getAllFieldsInFormDataFormat(form_id);
                form_data.append("id", $("#id").val());

                axios.post(
                        "{{ url('section/store') }}",
                        form_data
                    ).then(function(response) {
                        const obj = response.data;
                        if (obj.success == true) {
                            $('#processing-spinner').hide();
                            successSweetAlert(obj.message);
                            $("#id").val(obj.data.id);
                            setTimeout(function() {
                                window.location.href = "{{ url('section') }}"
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
