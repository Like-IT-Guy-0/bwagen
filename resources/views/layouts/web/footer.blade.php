<head>
    <style>
        .list-unstyled li {
            font-weight: 600 !important;
            padding: 9px 0 !important;
        }

        .list-unstyled li:first-child {
            border-bottom: 0px solid #e6e6e6 !important;
            margin-bottom: 0px !important;
        }

        .footer h6 {
            color: #ffffff !important;
            font-size: 18px !important;
            margin-bottom: 20% !important;
            margin-left: 12px !important;
            font-weight: 700 !important;
        }

        .col-md-4.footer-socialmedia {
            padding-top: 1% !important;
        }
    </style>
</head>
<div style="background: #f4f4f4">
    <div class="container">
        <div class="row">
            <div class="col-md-12 center">
                <h1 style="text-align: center !important; margin-top: 2%;" class="heading-red">Free Access More Than</h1>

                <h3 style="text-align: center !important; margin-top: 1%;" class="heading-blue">100,000 Vehicles</h3>
                <h2 style="text-align: center !important; margin-top: 1%;" class="heading-small">at Bwagen</h2>
                <p style="text-align: justify !important; margin-top: 1%;" class="center-box">
                    Bwagen is one of Japan's largest exporters, dealing in used and new
                    automobiles, auto parts, pickup trucks, and machinery. Bwagen exports a broad
                    range of vehicles, ranging from fuel-efficient little cars to huge buses and
                    construction machinery.
                    <br>
                    <br> Bwagen's main company philosophy is "Customer Comes First." In a short
                    period of time, our corporate philosophy allowed us to increase our happy customers all over
                    the world. In numerous ways, we provide
                    the greatest assistance and personalized solutions to our valued clients.
                    <br>
                    <br> Our worldwide sales force, which speaks six languages fluently, guarantees that contact
                    with our clients from five continents and 107 countries is easy, quick, and comfortable. Our
                    agents are not only experts in the subject
                    of purchasing and logistics, but they can also provide you with sound advice on local
                    customs rules and the most cost-effective approach to import a car in particular.<br>
                    <br> For the people of <span id="MainContent_lblCountry4"></span>, Bwagen is
                    the best option.
                </p>
            </div>

            <div class="col-md-12 center support-box">
                <h1 class="heading-gray-large ">Assistance And Support</h1>
            </div>

            <div class="row">
                <div class="col-md-5" style="height: 200px;border-radius: 40px;padding: 15px;background: white;float: left;">
                    <img src="{{ asset('web/img/icon-safe.png') }}" alt="">
                    <div class="heading-support">Lowest Rates</div>
                    Bwagen has the best pricing in the business.
                </div>

                <div class="col-md-2" style="padding-top: 5%;">

                    <------------------------------------------------------------------------------------------------------------------------------------------------------------------------>

                </div>

                <div class="col-md-5" style="height: 200px;border-radius: 40px;padding: 15px;background: white;float: right;">
                    <img src="{{ asset('web/img/icon-no-transaction.png') }}" alt="">
                    <div class="heading-support">Quick Response</div>
                    Our Professional Consultants will assist you throughout the process and ensure that your
                    vehicle is delivered quickly.
                </div>
            </div>

            <br>

            <div class="row">
                <div class="col-md-5" style="height: 200px;border-radius: 40px;padding: 15px;background: white;float: left;">
                    <img src="{{ asset('web/img/icon-import.png') }}" alt="">
                    <div class="heading-support">Import Regulations</div>
                    Japanese Used Cars are subject to import regulations in over 100 countries.
                </div>

                <div class="col-md-2" style="padding-top: 5%;">

                    <------------------------------------------------------------------------------------------------------------------------------------------------------------------------>

                </div>

                <div class="col-md-5" style="height: 200px;border-radius: 40px;padding: 15px;background: white;float: right;">
                    <img src="{{ asset('web/img/icon-support.png') }}" alt="">
                    <div class="heading-support">Assistance And Support</div>
                    Do you have a question or require assistance? Please do not hesitate to contact us at any
                    time.
                </div>
            </div>

        </div>
    </div>
    <br>
</div>

{{-- <div class="container mt-50 footer-widget">
    <div class="row">
        @foreach (footerMakesList()->chunk(10) as $chunk)
            <div class="col-md-2 col-xs-6">
                <div class="widget-title">Cars by Make</div>
                <ul>
                    @foreach ($chunk as $make)
                        <li><a href="{{url('listings?make='. $make->id)}}">{{ $make->name }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach

        @foreach (footerModelsList()->chunk(10) as $chunk)
            <div class="col-md-2 col-xs-6">
                <div class="widget-title">Cars by Model</div>
                <ul>
                    @foreach ($chunk as $model)
                        <li><a href="{{url('listings?model='. $model->id)}}">{{ $model->name }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</div> --}}

<footer style="display: none">
    <div class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="footer-logo">
                        <img src="{{ asset('web/img/sk-japan-logo-white.png') }}" alt="" />
                    </div>

                    <p>
                        People in
                        <span id="lblCountry2"></span> frequently choose a used automobile, and Japanese
                        used cars are particularly popular in the nation due to their reliability and cost.
                        Hundreds of used Japanese automobiles can be seen
                        on
                        <span id="lblCountry3"></span>'s highways.
                    </p>

                </div>
                <div class="col-md-4 footer-contact">
                    <p><i class="fa fa-map-marker" aria-hidden="true"></i>Gifu-Ken Nakatsugawa Shi.
                        <br />Naegi 4933-3, Japan 508-0101
                    </p>

                    <p>
                        <i class="fa fa-phone" aria-hidden="true"></i><a href="https://wa.me/81345793390?text=">+ 81
                            345793390</a>, <a href="tel:+1 6146965519">+1 614-696-5519</a>, <a
                            href="tel:+81 7089680865">+81
                            70-8968-0865</a><br>

                    </p>

                    <p><i class="fa fa-envelope-o" aria-hidden="true"></i> <a
                            href="mailto:ask@bwagen.com">ask@bwagen.com</a> </p>


                </div>
                <div class="col-md-4 footer-socialmedia">

                    <div class="socialmmedia-main-footer"><a href="#" class="instagram"><i
                                class="fa fa-instagram"></i></a><a href="#" class="facebook"><i
                                class="fa fa-facebook"></i></a><a href="#" class="whatsapp"><i
                                class="fa fa-whatsapp"></i></a><a href="#" class="linkedin"><i
                                class="fa fa-linkedin"></i></a>
                        <a href="#" class="youtube"><i class="fa fa-youtube"></i></a>
                    </div>


                    <p><a href="#">Privacy</a> | <a href="#">Cookie</a> | <a href="#">Terms</a> |
                        <a href="#">Disclaimer</a>
                    </p>
                    <p>©<?= date('Y') ?> Bwagen. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
</footer>

<footer class="footer mt-5">
    <div class="container py-4">
        <div class="row">
            <!-- Logo Section -->
            <div class="col-md-2 footer-logo">
                <img src="{{ asset('web/img/sk-japan-logo-white.png') }}" alt="Logo">
            </div>
            <!-- Product Section -->
            <div class="col-md-2">
                <h6>Product</h6>
                <ul class="list-unstyled">
                    <li><a href="#">Search By</a></li>
                    <li><a href="#">Trade-in or Sell</a></li>
                    <li><a href="{{ url('/contact-us') }}">Car Advice</a></li>
                    <li><a href="{{url('listings?slug=best_deals')}}">Best Cars</a></li>
                    <li><a href="{{ url('/contact-us') }}">Research Cars</a></li>
                </ul>
            </div>
            <!-- Company Section -->
            <div class="col-md-2">
                <h6>Company</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ url('/about-us') }}">About Us</a></li>
                    <li><a href="{{ url('/contact-us') }}">Contact Us</a></li>
                    <li><a href="{{ url('/contact-us') }}">Advertise With Us</a></li>
                </ul>
            </div>
            <!-- Resources Section -->
            <div class="col-md-2">
                <h6>Resources</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ url('/contact-us') }}">Calculators</a></li>
                    <li><a href="{{ url('/about-us') }}">Contributors</a></li>
                    <li><a href="{{ url('/site-map') }}">Sitemap</a></li>
                </ul>
            </div>
            <!-- Legal Section -->
            <div class="col-md-2">
                <h6>Legal</h6>
                <ul class="list-unstyled">
                    <li><a href="{{url('terms')}}">Terms of Use</a></li>
                    <li><a href="{{url('privacy_policy')}}">Privacy Policy</a></li>
                    <li><a href="{{url('fraud')}}">Fraud Awareness</a></li>
                    {{-- <li><a href="#">Do Not Sell My Information</a></li>
                    <li><a href="#">Cookie Policy</a></li> --}}
                </ul>
            </div>
            <!-- Quick Searches Section -->
            <div class="col-md-2">
                <h6>Quick Searches</h6>
                <ul class="list-unstyled">
                    <li><a href="{{url('listings?max_price=10000&min_price=0')}}">Used Trucks Under $10,000</a></li>
                    <li><a href="{{url('listings')}}">Used Cars Near Me</a></li>
                    {{-- <li><a href="#">Used Trucks For Sale Near Me</a></li> --}}
                    <li><a href="{{url('listings?slug=best_deals')}}">Used Hottest Cars</a></li>
                </ul>
            </div>

            <div class="col-md-4 footer-socialmedia" style="float: right">
                <div class="socialmmedia-main-footer" style="float: right">
                    <a href="#" class="instagram"><i class="fa fa-instagram"></i></a>
                    <a href="#" class="facebook"><i class="fa fa-facebook"></i></a>
                    <a href="https://wa.me/447982312743" class="whatsapp"><i class="fa fa-whatsapp"></i></a>
                    <a href="#" class="linkedin"><i class="fa fa-linkedin"></i></a>
                    <a href="#" class="youtube"><i class="fa fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>
<div class="row" style="background: #fff;width: 100%;">
    <div class="col-md-6">
        <p class="mb-0" style="padding-left: 5%;color: black;">©<?= date('Y') ?> Bwagen. All Rights Reserved.</p>
    </div>
    <div class="col-md-6">
        {{-- <p class="mb-0" style="padding-left: 8%;color: black;">Some content provided by and under copyright by
            Autodata, Inc. &copy; 1986-2024.</p> --}}
    </div>
</div>
