@extends('layouts.web.app')

<head>
    <style>
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .sitemap-item {
            font-size: 18px;
            background-color: #0b263a;
            color: white;
            padding: 12px;
            border-radius: 5px;
            transition: all 0.3s;
            display: flex
        ;
            justify-content: space-between;
            align-items: center;
            font-weight: bolder;
            text-decoration: overline;
            margin-top: 1%;
        }
        .sitemap-item:hover {
            background-color: #00b333;
            color: #ffffff;
        }
        .sitemap-item a {
            color: white;
            text-decoration: none;
            flex-grow: 1;
        }
        .arrow {
            font-weight: bold;
        }
    </style>
</head>

@section('content')
    <div class="container"  id="site-map-page">
        <br>
        <h2 class="text-center">Site Map</h2>
        <br>
        <ul class="list-group">
            <li class="list-group-item sitemap-item"><a target="_blank" href="{{ url('/') }}">Home</a></li>
            <li class="list-group-item sitemap-item"><a target="_blank" href="{{ route('about-us') }}">About Us</a></li>
            <li class="list-group-item sitemap-item"><a target="_blank" href="{{ route('privacy_policy') }}">Privacy Policy</a></li>
            <li class="list-group-item sitemap-item"><a target="_blank" href="{{ route('terms') }}">Terms & Conditions</a></li>
            <li class="list-group-item sitemap-item"><a target="_blank" href="{{ route('fraud') }}">Fraud Prevention</a></li>
            <li class="list-group-item sitemap-item"><a target="_blank" href="{{ route('contact-us') }}">Contact Us</a></li>
            <li class="list-group-item sitemap-item"><a target="_blank" href="{{ route('thankyou') }}">Thank You</a></li>
            <li class="list-group-item sitemap-item"><a target="_blank" href="{{ route('faq') }}">FAQ</a></li>
            <li class="list-group-item sitemap-item"><a target="_blank" href="{{ route('how-to-buy') }}">How to Buy</a></li>
            <li class="list-group-item sitemap-item"><a target="_blank" href="{{ route('auction') }}">Auction</a></li>
            <li class="list-group-item sitemap-item"><a target="_blank" href="{{ route('listings') }}">Listings</a></li>
            <li class="list-group-item sitemap-item"><a target="_blank" href="{{ route('details', ['id' => 'fdf6bb13-f11e-45ff-92bd-d4d0ed20f677']) }}">Vehicle Details (Example ID)</a></li>
            <li class="list-group-item sitemap-item"><a target="_blank" href="{{ route('submit_requests') }}">Submit Requests</a></li>
            <li class="list-group-item sitemap-item"><a target="_blank" href="{{ route('quote_requests') }}">Quote Requests</a></li>
        </ul>
    </div>
@endsection

@push('page-scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const element = document.querySelector("#site-map-page");
        if (element) {
            element.scrollIntoView({ behavior: "smooth" });
        }
    });
</script>
@endpush
