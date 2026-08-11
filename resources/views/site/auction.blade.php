@extends('layouts.web.app')

@section('content')
    <div id="auction-page" class="container mt-50">
        <div class="row mb-30">
            <div class="col-md-12">
                <div class="how-get-profoma ">
                    <h2 class="heading-main center center-box">Auction Process</h2>

                </div>
            </div>

            <div class="col-md-12 profoma-steps auction how-get-auction howto mt-40">
                <div class="col-md-3 mb-50">
                    <div class="heading-step">Step 01</div>
                    <div class="heading-step-number  mb-20">Get Auction</div>

                    <img src="{{ asset('web/img/auction-step01.jpg') }}" class="advert-banner-horizontal">
                    <p>Our Auction Experts are available to give you auction guidance.</p>
                </div>

                <div class="col-md-3 mb-50">
                    <div class="heading-step">Step 02</div>
                    <div class="heading-step-number mb-20">Find a car</div>

                    <img src="{{ asset('web/img/auction-step02.jpg') }}" class="advert-banner-horizontal">
                    <p>Find the best deal on a car at auction with the advice of our Auction Experts.</p>

                </div>

                <div class="col-md-3 mb-50">
                    <div class="heading-step">Step 03</div>
                    <div class="heading-step-number mb-20">Send Deposit</div>

                    <img src="{{ asset('web/img/auction-step03.jpg') }}" class="advert-banner-horizontal">
                    <p>Make a deposit to Sikander Corporation.</p>
                </div>

                <div class="col-md-3 mb-50">
                    <div class="heading-step">Step 04</div>
                    <div class="heading-step-number mb-20">Order Form</div>

                    <img src="{{ asset('web/img/auction-step04.jpg') }}" class="advert-banner-horizontal">
                    <p>After Sikander Corporation has confirmed your payment, fill out an Order Form. </p>
                </div>


                <div class="col-md-3 mb-50">
                    <div class="heading-step">Step 05</div>
                    <div class="heading-step-number mb-20">Bidding</div>

                    <img src="{{ asset('web/img/auction-step05.jpg') }}" class="advert-banner-horizontal">
                    <p>Sikander Corporation will place a bid on your behalf for the vehicle. </p>
                </div>


                <div class="col-md-3 mb-50">
                    <div class="heading-step">Step 06</div>
                    <div class="heading-step-number mb-20">Confirmation</div>

                    <img src="{{ asset('web/img/auction-step06.jpg') }}" class="advert-banner-horizontal">
                    <p>Sikander Corporation will send you a confirmation email with the exact cost of your
                        order.</p>
                </div>

                <div class="col-md-3 mb-50">
                    <div class="heading-step">Step 07</div>
                    <div class="heading-step-number mb-20">Payment of the Remaining Balance</div>

                    <img src="{{ asset('web/img/auction-step07.jpg') }}" class="advert-banner-horizontal">
                    <p>As Sikander Corporation settles the auction, make the balance payment within a week after
                        confirmation.</p>
                </div>

                <div class="col-md-3 mb-50">
                    <div class="heading-step">Step 08</div>
                    <div class="heading-step-number mb-20">Inspection & Shipment</div>

                    <img src="{{ asset('web/img/auction-step08.jpg') }}" class="advert-banner-horizontal">
                    <p>Sikander Corporation arranges for inspection (if necessary) and shipping when the balance
                        has been cleared.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('page-scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const element = document.querySelector("#auction-page");
        if (element) {
            element.scrollIntoView({ behavior: "smooth" });
        }
    });
</script>
@endpush
