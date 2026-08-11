<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', ':: Bwagen ::') }}</title>

    <!-- Call CSS -->
    @include('helpers.styles')

    <style>
        .border1 {
            width: 175px;
            height: 44px;
            border: 1px solid #dee2e6 !important;
            transform: rotate(90deg);
            position: fixed;
            right: -100px;
            top: 460px;
            background-color: #f3f6f9;
            border-radius: 6px 6px 0px 0px;
            border: 1px solid #006baf !important;
        }

        .c-show-read-more .c-more-text {
            display: none !important;
        }

        .processing-spinner {
            top: 0% !important;
            background-color: #c76d77d9;
            position: fixed;
            width: 100%;
            height: 100%;
            z-index: 2000;
            opacity: 0.70;
        }

        h6.head-btn1 {
            color: #006baf;

        }

        a#vert-tabs-home-tab,
        a#vert-tabs-profile-tab,
        a#vert-tabs-messages-tab,
        a#vert-tabs-settings-tab,
        a#vert-tabs-settings5-tab,
        a#vert-tabs-settings6-tab,
        a#vert-tabs-settings7-tab {
            background: #f8f9fa;
            border: 1px solid #ffc107;
            border-radius: 6px;
            color: #ffc107;
            text-align: center;
            width: 202px;
            padding: 11px;
            margin: 0px 20px 20px;
        }

        a#vert-tabss-home-tab,
        a#vert-tabss-profile-tab,
        a#vert-tabss-messages-tab,
        a#vert-tabss-settings-tab,
        a#vert-tabss-settings5-tab,
        a#vert-tabss-settings6-tab,
        a#vert-tabss-settings7-tab {
            background: #f8f9fa;
            border: 1px solid #ffc107;
            border-radius: 6px;
            color: #ffc107;
            text-align: center;
            width: 202px;
            padding: 11px;
            margin: 0px 20px 20px;
        }

        a.vert-tabs-home-tab,
        a.vert-tabs-profile-tab,
        a.vert-tabs-messages-tab,
        a.vert-tabs-settings-tab,
        a.vert-tabs-settings5-tab,
        a.vert-tabs-settings6-tab,
        a.vert-tabs-settings7-tab {
            background: #f8f9fa;
            border: 1px solid #ffc107;
            border-radius: 6px;
            color: #ffc107;
            text-align: center;
            width: 202px;
            padding: 11px;
            margin: 0px 20px 20px;
        }

        .bs-canvas-content.px-3.py-5 {
            padding-top: unset !important;
        }

        .nav-tabs.flex-column .nav-item.show .nav-link,
        .nav-tabs.flex-column .nav-link.active {
            background: #ffc107 !important;
            color: #fff !important;
        }

        .text-primary {
            color: #FFFFFF !important;
            font-weight: 900 !important;
            font-size: 18px !important;
            letter-spacing: 0.4px;
        }

        .bs-canvas-header.p-3.bg-primary.overflow-auto {
            background-color: #f8f9fa !important;
        }

        .form-control {
            width: 100% !important;
        }

        .content-sec {
            padding: 40px 0 0;
        }

        .content-sec h4 {
            font-weight: 600;
            font-size: 18px;
        }

        .input-group {
            -ms-flex-wrap: wrap;
            flex-wrap: inherit;
        }

        .offset-md-2 {
            margin-left: 2.666667%;
        }

        .row.portion {
            padding: 20px 0 0;
        }

        body:not(.sidebar-mini-md):not(.sidebar-mini-xs):not(.layout-top-nav) .content-wrapper,
        body:not(.sidebar-mini-md):not(.sidebar-mini-xs):not(.layout-top-nav) .main-footer,
        body:not(.sidebar-mini-md):not(.sidebar-mini-xs):not(.layout-top-nav) .main-header {
            margin-left: unset !important;
        }

        .container-fluid {
            padding-top: 80px;
            padding-left: 10px;
        }

        img.logo-brand {
            position: static;
            margin: 0 40px;
        }

        h6.top-time {
            color: #2a2929;
        }

        .bs-canvas-overlay {
            opacity: 0.85;
            z-index: 1100;
        }

        .bs-canvas {
            top: 0;
            z-index: 1110;
            overflow-x: hidden;
            overflow-y: auto;
            width: 770px;
            transition: margin .4s ease-out;
            -webkit-transition: margin .4s ease-out;
            -moz-transition: margin .4s ease-out;
            -ms-transition: margin .4s ease-out;
        }

        .bs-canvas-left {
            left: 0;
            margin-left: -770px;
        }

        .bs-canvas-right {
            right: 0;
            margin-right: -770px;
        }

        /* Only for demo */
        body {
            min-height: 100vh;
        }

        .border {
            width: 175px;
            height: 44px;
            border: 1px solid #dee2e6 !important;
            transform: rotate(90deg);
            position: fixed;
            right: -100px;
            top: 266px;
            background-color: #ffc107;
            border-radius: 6px 6px 0px 0px;
        }

        .d-flex.justify-content-around.my-5 {
            position: absolute;
        }

        h4.side-head {
            font-weight: 600;
            font-size: 18px;
            line-height: 37.14px;
            text-align: center;
        }

        .bg-dark {
            background-color: #343a4000 !important;
        }

        button.btn.btn-primary.light {
            background: #f8f9fa;
            border: 1px solid #ffc107;
            border-radius: 6px;
            color: #ffc107;
        }

        h6.head-btn {
            color: #fff;
        }

        .select2 {
            background-color: #f4f6f9;
        }

        .nav-tabs.flex-column {
            border-right: unset;
        }
    </style>
    @push('page-styles') @endpush
</head>

<body class="hold-transition light-mode sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
    <!-- Processing Spinner -->
    <div class="processing-spinner" id="processing-spinner" style="display: none">
        <div class="row">
            <div class="col-md-12 d-flex justify-content-center">
                <div class="spinner-border text-success" role="status"
                    style="width: 4rem;margin-left: 0%;height: 4rem;z-index: 20;">
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
            <div class="col-md-12 d-flex justify-content-center">
                <img src="{{ asset('web/blog-img/proccess-loader.gif') }}" width="250px" alt="loader" style="margin-left: 40%;margin-top: 5%;">
                <h1 style="margin-left: 40%;margin-top: 0%;color:#54ff00;">Please Wait...</h1>
            </div>
        </div>
    </div>

    @yield('content')

    <!-- Footer -->
    @include('layouts.footer')

    <!-- Call Scripts -->
    @include('helpers.scripts')
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        jQuery(document).ready(function($) {
            $(document).on('click', '#rebuttal-pull, .pull-bs-canvas-left', function() {

                $('body').prepend(
                    '<div class="bs-canvas-overlay bg-dark position-fixed w-100 h-100"></div>');
                if ($(this).hasClass('pull-bs-canvas-right'))
                    $('#rebuttal-canvas').addClass('mr-0');
                else
                    $('.bs-canvas-left').addClass('ml-0');
                return false;
            });

            $(document).on('click', '.bs-canvas-close, .bs-canvas-overlay', function() {
                var elm = $(this).hasClass('bs-canvas-close') ? $(this).closest('.bs-canvas') : $(
                    '.bs-canvas');
                elm.removeClass('mr-0 ml-0');
                $('.bs-canvas-overlay').remove();
                return false;
            });
        });

        jQuery(document).ready(function($) {
            $(document).on('click', '#sop-pull, .pull-bs-canvas-left', function() {
                $('body').prepend(
                    '<div class="bs-canvas-overlay bg-dark position-fixed w-100 h-100"></div>');
                if ($(this).hasClass('pull-bs-canvas-right'))
                    $('#sop-canvas').addClass('mr-0');
                else
                    $('.bs-canvas-left').addClass('ml-0');
                return false;
            });

            $(document).on('click', '.bs-canvas-close, .bs-canvas-overlay', function() {
                var elm = $(this).hasClass('bs-canvas-close') ? $(this).closest('.bs-canvas') : $(
                    '.bs-canvas');
                elm.removeClass('mr-0 ml-0');
                $('.bs-canvas-overlay').remove();
                return false;
            });
        });

        $(function() {
            //Initialize Select2 Elements
            $('.select2').select2()

            //Initialize Select2 Elements
            $('.select2bs4').select2({
                placeholder: "Select",
                theme: 'bootstrap4'
            });

            //readmore or less
            convertToReadMore("c-show-read-more");

            //Datemask dd/mm/yyyy
            $('#datemask').inputmask('dd/mm/yyyy', {
                'placeholder': 'dd/mm/yyyy'
            })
            //Datemask2 mm/dd/yyyy
            $('#datemask2').inputmask('mm/dd/yyyy', {
                'placeholder': 'mm/dd/yyyy'
            })
            //Money Euro
            $('[data-mask]').inputmask()

            //Date picker
            $('#reservationdate').datetimepicker({
                format: 'L'
            });

            //Date and time picker
            $('#reservationdatetime').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                }
            });

            //Date range picker
            $('#reservation').daterangepicker()
            //Date range picker with time picker
            $('#reservationtime').daterangepicker({
                timePicker: true,
                timePickerIncrement: 30,
                locale: {
                    format: 'MM/DD/YYYY hh:mm A'
                }
            })
            //Date range as a button
            $('#daterange-btn').daterangepicker({
                    ranges: {
                        'Today': [moment(), moment()],
                        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                        'This Month': [moment().startOf('month'), moment().endOf('month')],
                        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1,
                            'month').endOf('month')]
                    },
                    startDate: moment().subtract(29, 'days'),
                    endDate: moment()
                },
                function(start, end) {
                    $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format(
                        'MMMM D, YYYY'))
                }
            )

            //Timepicker
            $('#timepicker').datetimepicker({
                format: 'LT'
            })

            //Bootstrap Duallistbox
            $('.duallistbox').bootstrapDualListbox()

            //Colorpicker
            $('.my-colorpicker1').colorpicker()
            //color picker with addon
            $('.my-colorpicker2').colorpicker()

            $('.my-colorpicker2').on('colorpickerChange', function(event) {
                $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
            })

            $("input[data-bootstrap-switch]").each(function() {
                $(this).bootstrapSwitch('state', $(this).prop('checked'));
            })

        })
        // BS-Stepper Init
        document.addEventListener('DOMContentLoaded', function() {
            window.stepper = new Stepper(document.querySelector('.bs-stepper'))
        })

        // DropzoneJS Demo Code Start
        Dropzone.autoDiscover = false

        // Get the template HTML and remove it from the doumenthe template HTML and remove it from the doument
        var previewNode = document.querySelector("#template")
        previewNode.id = ""
        var previewTemplate = previewNode.parentNode.innerHTML
        previewNode.parentNode.removeChild(previewNode)

        var myDropzone = new Dropzone(document.body, { // Make the whole body a dropzone
            url: "/target-url", // Set the url
            thumbnailWidth: 80,
            thumbnailHeight: 80,
            parallelUploads: 20,
            previewTemplate: previewTemplate,
            autoQueue: false, // Make sure the files aren't queued until manually added
            previewsContainer: "#previews", // Define the container to display the previews
            clickable: ".fileinput-button" // Define the element that should be used as click trigger to select files.
        })

        myDropzone.on("addedfile", function(file) {
            // Hookup the start button
            file.previewElement.querySelector(".start").onclick = function() {
                myDropzone.enqueueFile(file)
            }
        })

        // Update the total progress bar
        myDropzone.on("totaluploadprogress", function(progress) {
            document.querySelector("#total-progress .progress-bar").style.width = progress + "%"
        })

        myDropzone.on("sending", function(file) {
            // Show the total progress bar when upload starts
            document.querySelector("#total-progress").style.opacity = "1"
            // And disable the start button
            file.previewElement.querySelector(".start").setAttribute("disabled", "disabled")
        })

        // Hide the total progress bar when nothing's uploading anymore
        myDropzone.on("queuecomplete", function(progress) {
            document.querySelector("#total-progress").style.opacity = "0"
        })

        // Setup the buttons for all transfers
        // The "add files" button doesn't need to be setup because the config
        // `clickable` has already been specified.
        document.querySelector("#actions .start").onclick = function() {
            myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED))
        }
        document.querySelector("#actions .cancel").onclick = function() {
            myDropzone.removeAllFiles(true)
        }
        // DropzoneJS Demo Code End
    </script>
</body>

</html>
