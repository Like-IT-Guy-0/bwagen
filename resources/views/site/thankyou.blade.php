@extends('layouts.web.app')

<head>
    <style>
        .error {
            color: #cf5151 !important;
            float: left !important;
            font-weight: 600 !important;
            padding: 2px !important;
            font-family: sans-serif !important;
        }

        .iti{
            width: 100% !important;
        }
    </style>
</head>

@section('content')
    <div class="container mt-30">
        <div class="row">
            <div class="col-md-12 text-center" id="vechile-detail-page">
                <img src="{{ asset('web/img/thank-you-contacting-us.png') }}" alt="thank you" style="margin-left: 25%;">
                <hr>
                <h4>Thank you for contacting us. We have received your message and our team is reviewing it. We will get back to you as soon as possible, typically within [timeframe, e.g., 24-48 hours].</h4>
                <hr>
                <a href="{{url('/')}}" class="KI-btn" style="margin-left: 43%;">
                    <i class="fa fa-home"></i>
                    Return to home
                </a>
            </div>
        </div>
    </div>
@endsection

@push('page-scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const element = document.querySelector("#vechile-detail-page");
            if (element) {
                element.scrollIntoView({ behavior: "smooth" });
            }
        });
    </script>
@endpush

