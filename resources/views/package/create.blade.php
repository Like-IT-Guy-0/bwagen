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
                        <li class="breadcrumb-item">Add Package</li>
                        <li class="breadcrumb-item active">Package</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <form acti on=""
 class="section_form_css" id="package_form">
        <input type="hidden" name="id" id="id" value="{{ isset($data->id) ? $data->id : '' }}">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Make:</strong>
                    <select class="form-control select2bs4" id="make_id" name="make_id">
                        <option value="">Select</option>
                        @isset($makes)
                            @foreach ($makes as $value)
                                <option value="{{ $value->id }}"
                                    @isset($data->make_id) {{ $data->make_id == $value->id ? 'selected' : '' }} @endisset>
                                    {{ $value->name }}</option>
                            @endforeach
                        @endisset
                    </select>
                </div>

                <div class="form-group">
                    <strong>Model:</strong>
                    <select class="form-control select2bs4" id="model_id" name="model_id">
                        <option value="">Select Make First</option>
                        @isset($data->model_id)
                            @isset($models)
                                @foreach ($models as $value)
                                    @if ($data->make_id == $value->make_id)
                                        <option value="{{ $value->id }}"
                                            @isset($data->model_id) {{ $data->model_id == $value->id ? 'selected' : '' }} @endisset>
                                            {{ $value->name }}</option>
                                    @endif
                                @endforeach
                            @endisset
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
        $(document).ready(function() {
            $('#make_id').on('change', function() {
                $('#processing-spinner').show();
                var makeId = $(this).val();

                // Clear the model dropdown
                $('#model_id').empty().append('<option value="">Select</option>').trigger('change');

                if (makeId) {
                    // Make AJAX request to fetch models for the selected make
                    $.ajax({
                        url: "{{ route('fetch.models.by.make') }}",
                        type: "POST",
                        data: {
                            make_id: makeId,
                            _token: "{{ csrf_token() }}" // Add CSRF token for security
                        },
                        success: function(response) {
                            // Populate the model dropdown
                            $.each(response, function(key, model) {
                                $('#model_id').append('<option value="' + model.id +
                                    '">' + model.name + '</option>');
                            });

                            // Re-initialize Select2 for model dropdown after updating options
                            $('#model_id').select2({
                                placeholder: 'Select',
                                allowClear: true
                            });
                            $('#processing-spinner').hide();
                        },
                        error: function(xhr) {
                            console.error("An error occurred while fetching models:", xhr);
                            $('#processing-spinner').hide();
                        }
                    });
                }
                $('#processing-spinner').hide();
            });
        });

        //Submit Form
        $("#package_form").validate({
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
                model_id: {
                    required: true,
                    maxlength: 200,
                },
            },
            messages: {},
            submitHandler: function(form) {
                $('#processing-spinner').show();
                var form_id = "package_form";
                var form_data = getAllFieldsInFormDataFormat(form_id);
                form_data.append("id", $("#id").val());

                axios.post(
                        "{{ url('package/store') }}",
                        form_data
                    ).then(function(response) {
                        const obj = response.data;
                        if (obj.success == true) {
                            $('#processing-spinner').hide();
                            successSweetAlert(obj.message);
                            $("#id").val(obj.data.id);
                            setTimeout(function() {
                                window.location.href = "{{ url('package') }}"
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
