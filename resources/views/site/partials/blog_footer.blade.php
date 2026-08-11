<div class="row" style="bottom: -50px;background-color: #181818 !important;position: relative;margin-top: 1%;">
    <div class="col-md-12" style="float: left !important;">
        <p class="mb-0" style="padding-top: 1%;padding-left: 1%;color: white;">©<?= date('Y') ?> Bwagen. All Rights Reserved.
        </p>
    </div>
</div>

<!-- jQuery Plugins -->
<script src="{{ asset('web/js/jquery.min.js') }}"></script>
<script src="{{ asset('web/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('web/js/jquery.stellar.min.js') }}"></script>
<script src="{{ asset('web/js/main.js') }}"></script>

<!-- Axios  -->
<script src="{{ asset('assets/plugins/axios/dist/axios.min.js') }}"></script>

<!-- SweetAlert2 js -->
<script src="{{ asset('assets/js/sweetalert2.min.js') }}"></script>

<!-- Tinymce -->
{{-- <script src="{{ asset('assets/plugins/tinymce/tinymce.min.js') }}" referrerpolicy="origin"></script> --}}

<!-- jQuery validations -->
<script src="{{ asset('viewly_assets/plugins/jquery-validation/jquery.validate.min.js') }}"></script>

<!-- general functions js -->
<script src="{{ asset('js/functions.js') }}"></script>

<script>
    $(function() {
        // intiTinymceNewPlugin('content');

        //Comment Submit Form
        $("#comment_post").validate({
            errorElement: 'span',
            rules: {
                name: {
                    required: true,
                    maxlength: 100,
                },
                email: {
                    required: false,
                    maxlength: 100,
                },
                content: {
                    required: true,
                },
                website: {
                    required: false,
                },
            },
            messages: {},
            submitHandler: function(form) {
                $('#processing-spinner').show();
                var form_id = "comment_post";
                var form_data = getAllFieldsInFormDataFormat(form_id);
                form_data.append("blog_id", $("#blog_id").val());

                axios.post(
                    "{{ url('blogs/details/add_comment') }}",
                    form_data
                ).then(function(response) {
                    const obj = response.data;
                    if (obj.success == true) {
                        $('#processing-spinner').hide();
                        successSweetAlert(obj.message);
                        $("#blog_id").val(obj.data.id);
                        setTimeout(function() {
                            location.reload();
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

        //Reply Comment Submit Form
        $("#reply-comment").validate({
            errorElement: 'span',
            rules: {
                name: {
                    required: true,
                    maxlength: 100,
                },
                email: {
                    required: false,
                    maxlength: 100,
                },
                content: {
                    required: true,
                },
                website: {
                    required: false,
                },
            },
            messages: {},
            submitHandler: function(form) {
                $('#customModal').fadeOut();
                $('#processing-spinner').show();
                var form_id = "reply-comment";
                var form_data = getAllFieldsInFormDataFormat(form_id);
                form_data.append("comment_id", $("#comment_id").val());

                axios.post(
                    "{{ url('blogs/details/add_comment_reply') }}",
                    form_data
                ).then(function(response) {
                    const obj = response.data;
                    if (obj.success == true) {
                        $('#processing-spinner').hide();
                        successSweetAlert(obj.message);
                        $("#comment_id").val(obj.data.id);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    } else {
                        $('#customModal').fadeOut();
                        somethingWentWrongSweetAlert(obj.message);
                        $('#processing-spinner').hide();
                    }
                })
                .catch(function(error) {
                    $('#customModal').fadeOut();
                    $('#processing-spinner').hide();
                    console.log(error);
                    somethingWentWrongSweetAlert(JSON.stringify(error.response.data.errors));
                });
            }
        });

        //Comment Submit Form
        $("#news_post").validate({
            errorElement: 'span',
            rules: {
                email: {
                    required: true,
                    maxlength: 100,
                },
            },
            messages: {},
            submitHandler: function(form) {
                $('#processing-spinner').show();
                var form_id = "news_post";
                var form_data = getAllFieldsInFormDataFormat(form_id);

                axios.post(
                    "{{ url('blogs/subscribe_newsletter') }}",
                    form_data
                ).then(function(response) {
                    const obj = response.data;
                    if (obj.success == true) {
                        $('#processing-spinner').hide();
                        successSweetAlert(obj.message);
                        $("#id").val(obj.data.id);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    } else {
                        somethingWentWrongSweetAlert(obj.message);
                        $('#processing-spinner').hide();
                    }
                })
                .catch(function(error) {
                    $('#processing-spinner').hide();
                    console.log(error);
                    somethingWentWrongSweetAlert(JSON.stringify(error.response.data.message));
                });
            }
        });
    });
</script>
