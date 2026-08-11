<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- this styles only adds some repairs on idevices  -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', ':: Bwagen ::') }}</title>
    <link rel="icon" type="image/x-icon" href="{{asset('favicon.png')}}">

    <!-- Call CSS -->
    @include('helpers.web.styles')

    <!-- Additional CSS -->
    @yield('OptionalCSS')

    <style>
        .wapp-signature {
            display: none !important;
        }

        #header .container {
            color: turquoise !important;
            font-weight: 500 !important;
        }

        .error {
            color: #d51c2e !important;
            font-weight: 600 !important;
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

        .c-show-read-more .c-more-text {
            display: none !important;
        }

        .even {
            background-color: #e5e9ef !important;
        }

        .ajaxmodal {
            background-color: Black;
            height: 100%;
            left: 0;
            opacity: 0.6;
            padding-top: 25%;
            position: fixed;
            right: 0;
            top: 0;
            width: 100%;
            z-index: 999;
        }

        .ajaxcenter {
            background-color: black;
            border-radius: 10px;
            margin: 0 auto;
            opacity: 1;
            padding: 10px;
            text-align: center;
            width: 80px;
            z-index: 1000;
        }

        .ajaxcenter img {
            margin: 0 auto;
        }
    </style>

    @push('page-styles')
    @endpush
</head>

<body id="bodyMaster">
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

    <div class="site_wrapper">
        @include('layouts.web.header')

        <!-- Response Message -->
        @if ($message = Session::get('success'))
            <div class="row mt-2 ml-2 mr-2" id="onload-alert-success">
                <div class="col-12 bg-white text-dark p-0 alert shadow p-0 mb-5 bg-body rounded alert-dismissible fade show align-middle d-flex"
                    role="alert">
                    <i class="ps-3 pt-1 far fa-check-circle text-success h3"></i>
                    <p style="padding-top: 1.3%;padding-left: 15px;padding-bottom: 0px;margin: 0px;">
                        {{ $message }}</p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                    </button>
                </div>
            </div>
        @endif

        @if ($message = Session::get('error'))
            <div class="row mt-2 ml-2 mr-2" id="onload-alert-danger">
                <div class="col-12 bg-white text-dark p-0 alert shadow p-0 mb-5 bg-body rounded alert-dismissible fade show align-middle d-flex"
                    role="alert">
                    <i class="ps-3 pt-1 far fa-times-circle text-danger h3"></i>
                    <p style="padding-top: 1.3%;padding-left: 15px;padding-bottom: 0px;margin: 0px;">
                        {{ $message }}</p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                    </button>
                </div>
            </div>
        @endif

        @yield('content')

        @include('layouts.web.footer')
    </div>

    <!-- Call Scripts -->
    @include('helpers.web.scripts')

    <!-- Additional Scripts -->
    @push('page-scripts')
    @endpush
    <!-- Additional Scripts -->

    <script type="text/javascript">
        function resetBox(box, defaultvalue) {
            if (box.value == defaultvalue) {
                box.value = "";
            }
        }

        function resetBox2(box, defaultvalue) {
            if (box.value != defaultvalue && box.value == "") {
                box.value = defaultvalue;
            }
        }
    </script>

    <!-- Whatsapp -->

    <script
        src='https://oweb.zohowebstatic.com/sites/oweb/js/r/whatsapp-widget-generator.js'
        async
        onLoad="widget_whatsappButton({
            buttonName: 'Start Chat',
            brandImageUrl: '%3Cspan%20class%3D%22wapp-txtImg%22%3EB%3C%2Fspan%3E',
            brandName: 'Hi',
            brandStatusText: 'Typically replies within a day',
            buttonSize: 'medium',
            buttonPosition: 'bottom-right',
            phoneNumber: '447982312743',
            welcomeMessage: 'Welcome to Bwagen!',
            prefillMessages: 'I am looking for:',
            replyOptions: 'Support Assitance,Billing & Payment Queries,Inquiry Queries'
        })"
    >
    </script>
</body>

</html>
