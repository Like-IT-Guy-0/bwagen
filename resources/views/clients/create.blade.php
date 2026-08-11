@extends('layouts.app')

@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Client</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    <a class="btn btn-info" href="{{ url('client') }}"> Back</a>
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Add Client</li>
                        <li class="breadcrumb-item active">Client</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <form acti on=""
 class="section_form_css" id="client_form">
        <input type="hidden" name="id" id="id" value="{{ isset($data->id) ? $data->id : '' }}">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Name:</strong>
                    <input class="form-control" type="text" id="name" name="name"
                        value="@isset($data->user->name) {{ $data->user->name }} @endisset">
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Email:</strong>
                    <input class="form-control" type="email" id="email" name="email"
                        value="@isset($data->user->email) {{ $data->user->email }} @endisset">
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Contact:</strong>
                    <input class="form-control" type="text" id="contact" name="contact"
                        value="@isset($data->user->contact){{$data->user->contact}}@endisset">
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Company Name:</strong>
                    <input class="form-control" type="text" id="company_name" name="company_name"
                        value="@isset($data->company_name) {{ $data->company_name }} @endisset">
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Office Address:</strong>
                    <input class="form-control" type="text" id="office_address" name="office_address"
                        value="@isset($data->office_address) {{ $data->office_address }} @endisset">
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Logo:</strong>
                    <input class="form-control" type="file" id="logo" name="logo"
                        onchange="valid_ext_image_only(this)">
                </div>
            </div>

            @isset($data->logo)
                @push('page-scripts')
                    <script>
                        srcToFile("{{ url($data->logo) }}", "logo", "logo");
                    </script>
                @endpush
            @endisset

            <div class="col-xs-12 col-sm-12 col-md-12 text-left">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>
    </form>
@endsection

@push('page-scripts')
    <script>
        //Submit Form
        $("#client_form").validate({
            errorElement: 'span',
            rules: {
                name: {
                    required: true,
                    maxlength: 100,
                },
                email: {
                    required: true,
                    maxlength: 40,
                },
                contact: {
                    required: true,
                    maxlength: 40,
                    digits: true,
                },
                company_name: {
                    // required: true,
                    maxlength: 200,
                },
                office_address: {
                    // required: true,
                    maxlength: 200,
                },
                logo: {
                    required: true,
                },
            },
            messages: {},
            submitHandler: function(form) {
                $('#processing-spinner').show();
                var form_id = "client_form";
                var form_data = getAllFieldsInFormDataFormat(form_id);
                form_data.append("id", $("#id").val());

                axios.post(
                    "{{ url('client/store') }}",
                    form_data
                ).then(function(response) {
                    const obj = response.data;
                    if (obj.success == true) {
                        $('#processing-spinner').hide();
                        successSweetAlert(obj.message);
                        $("#id").val(obj.data.id);
                        setTimeout(function() {
                            window.location.href = "{{ url('client') }}"
                        }, 1000);
                    } else {
                        $('#processing-spinner').hide();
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
