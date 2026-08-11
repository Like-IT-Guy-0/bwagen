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
                        <li class="breadcrumb-item">Add Blog</li>
                        <li class="breadcrumb-item active">Blog</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <form action="" class="section_form_css" id="blog_form">
        <input type="hidden" name="id" id="id" value="{{ isset($data->id) ? $data->id : '' }}">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Title:</strong>
                    <input class="form-control" type="text" id="title" name="title"
                        value="@isset($data->title) {{ $data->title }} @endisset">
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Category:</strong>
                    <select class="form-control select2bs4" id="category_id" name="category_id">
                        <option value="">Select</option>
                        @isset($categories)
                            @foreach ($categories as $value)
                                <option value="{{ $value->id }}"
                                    @isset($data->category_id) {{ $data->category_id == $value->id ? 'selected' : '' }} @endisset>
                                    {{ $value->name }}</option>
                            @endforeach
                        @endisset
                    </select>
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Upload Title Image:</strong>
                    <input type="file" name="image" id="image" {{ !isset($data) ? 'required' : '' }}>
                </div>
            </div>

            @if (isset($data->image) && $data->image)
                <div class="col-xs-12 col-sm-12 col-md-12">
                    <strong>Title Image</strong>
                    <img src="{{ asset('uploads/blog/images/' . $data->image) }}" alt="{{ $data->image }}">
                </div>
            @endif

            <div class="col-xs-12 col-sm-12 col-md-12">
                <hr>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Content:</strong>
                    <textarea class="form-control content" name="content" id="content" required>
                        @isset($data->content)
                        {{ $data->content }}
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
            intiTinymceNewPlugin('content');

            setTimeout(() => {
                document.querySelectorAll('.tox-notification').forEach(el => el.style.display = 'none');
            }, 1000);
        });

        //Submit Form
        $("#blog_form").validate({
            errorElement: 'span',
            rules: {
                title: {
                    required: true,
                    maxlength: 100,
                },
                image: {
                    required: true,
                },
                content: {
                    required: true,
                },
                category_id: {
                    required: true,
                },
            },
            messages: {},
            submitHandler: function(form) {
                let content = tinymce.get('content').getContent();
                if (!content.trim()) {
                    somethingWentWrongSweetAlert('Content is required!');
                    // e.preventDefault(); // Prevent form submission
                    return false;
                }

                $('#processing-spinner').show();
                var form_id = "blog_form";
                var form_data = getAllFieldsInFormDataFormat(form_id);
                form_data.append("id", $("#id").val());

                axios.post(
                    "{{ url('blog/store') }}",
                    form_data
                ).then(function(response) {
                    const obj = response.data;
                    if (obj.success == true) {
                        $('#processing-spinner').hide();
                        successSweetAlert(obj.message);
                        $("#id").val(obj.data.id);
                        setTimeout(function() {
                            window.location.href = "{{ url('blog') }}"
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
