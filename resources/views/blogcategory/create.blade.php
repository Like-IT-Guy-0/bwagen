@extends('layouts.app')

@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Blog Category</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    <a class="btn btn-info" href="{{ url('blog-category') }}"> Back</a>
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Add Blog Category</li>
                        <li class="breadcrumb-item active">Blog Category</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <form action="" class="section_form_css" id="blog_category_form">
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
                <hr>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Description:</strong>
                    <textarea class="form-control description" name="description" id="description" required>
                        @isset($data->description)
                        {{ $data->description }}
                        @endisset
                    </textarea>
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
        $(function() {
            intiTinymceNewPlugin('description');

            setTimeout(() => {
                document.querySelectorAll('.tox-notification').forEach(el => el.style.display = 'none');
            }, 1000);
        });

        //Submit Form
        $("#blog_category_form").validate({
            errorElement: 'span',
            rules: {
                name: {
                    required: true,
                    maxlength: 50,
                },
                description: {
                    required: true,
                },
            },
            messages: {},
            submitHandler: function(form) {
                let description = tinymce.get('description').getContent();
                if (!description.trim()) {
                    somethingWentWrongSweetAlert('Description is required!');
                    // form.preventDefault(); // Prevent form submission
                    return false;
                }

                $('#processing-spinner').show();
                var form_id = "blog_category_form";
                var form_data = getAllFieldsInFormDataFormat(form_id);
                form_data.append("id", $("#id").val());

                axios.post(
                    "{{ url('blog-category/store') }}",
                    form_data
                ).then(function(response) {
                    const obj = response.data;
                    if (obj.success == true) {
                        $('#processing-spinner').hide();
                        successSweetAlert(obj.message);
                        $("#id").val(obj.data.id);
                        setTimeout(function() {
                            window.location.href = "{{ url('blog-category') }}"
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
