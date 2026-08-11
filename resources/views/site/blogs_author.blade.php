<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <title>Author</title>

    <!-- Google font -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700%7CMuli:400,700" rel="stylesheet">

    <!-- Bootstrap -->
    <link href='{{ asset('web/js/mainmenu/bootstrap.min.css') }}' rel="stylesheet">

    <!-- CSS -->
    <link href='{{ asset('web/css/blog.min.css') }}' rel="stylesheet">

    <!-- Font Awesome Icon -->
    <link rel="stylesheet" href="{{ asset('web/font-awesome/css/font-awesome.min.css') }}">
</head>

@push('page-styles')
    <style>
        h1,h2,h5 {
            margin-top: 5px !important;
            margin-bottom: 1px !important;
        }
    </style>
@endpush

<body>
    <!-- HEADER -->
    @include('site.partials.blog_header')
    <!-- PAGE HEADER -->
    <div id="post-header" class="page-header">
        <div class="page-header-bg"
            style="background-image: url('{{ asset('web/images/author.jpg') }}');background-position: center;background-size: cover;">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12" style="text-align: center;">
                    <h1>Author</h1>
                </div>
            </div>
        </div>
    </div>
    <!-- /PAGE HEADER -->
    <!-- HEADER -->

    <!-- SECTION -->
    <div class="section">
        <!-- container -->
        <div class="container">
            <header class="bg-dark text-white text-center py-4">
                <h1>Who We Are?</h1>
            </header>

            <hr>
            <section class="container">
                <p class="lead text-center">Welcome to <strong>Bwagen</strong>, your trusted partner in sourcing
                    high-quality,
                    pre-owned vehicles from around the world.</p>
                <p class="text-center">We are a global automobile trading company dedicated to making car ownership
                    simple, fast,
                    and affordable.</p>
            </section>

            <hr>
            <section class="container">
                <h2 class="text-center">Our Journey</h2>
                <p>Bwagen began its humble journey in Tokyo, Japan, with a vision to revolutionize the automobile
                    trading
                    industry. With a commitment to excellence and integrity, we have carved out a niche as one of the
                    leading
                    automobile trading companies globally. Since our inception, we have navigated the complexities of
                    the
                    automobile market with innovative ideas and unparalleled dedication.</p>
                <p>Today, we proudly source our vehicles from Japan, Germany, Thailand, and the UK, leveraging each
                    market’s
                    strengths to offer a diverse range of high-quality, reliable cars. Our expansive global network
                    ensures that
                    our customers have access to top-rated vehicles tailored to their specific needs and preferences.
                </p>
            </section>

            <hr>
            <section class="container">
                <h2 class="text-center">Our Global Reach</h2>
                <div class="row text-center">
                    <div class="col-md-6">
                        <h5>🌍 Caribbean Region</h5>
                        <p>🇯🇲 Jamaica | 🇹🇹 Trinidad and Tobago | 🇧🇧 Barbados | 🇧🇸 Bahamas</p>
                    </div>
                    <div class="col-md-6">
                        <h5>🌍 Africa</h5>
                        <p>🇰🇪 Kenya | 🇹🇿 Tanzania | 🇿🇲 Zambia | 🇧🇼 Botswana | 🇿🇼 Zimbabwe | 🇲🇺 Mauritius |
                            🇿🇦
                            South Africa | 🇬🇭 Ghana | 🇳🇬 Nigeria</p>
                    </div>
                </div>

                <br>
                <div class="row text-center">
                    <div class="col-md-6">
                        <h5>🌍 Australasia</h5>
                        <p>🇦🇺 Australia | 🇳🇿 New Zealand | 🇵🇬 Papua New Guinea | 🇫🇯 Fiji</p>
                    </div>
                    <div class="col-md-6">
                        <h5>🌍 Europe</h5>
                        <p>🇬🇧 United Kingdom | 🇮🇪 Ireland | 🇨🇾 Cyprus | 🇲🇹 Malta</p>
                    </div>
                </div>

                <br>
                <div class="row text-center">
                    <div class="col-md-6">
                        <h5>🌍 South America</h5>
                        <p>🇬🇾 Guyana | 🇸🇷 Suriname</p>
                    </div>
                    <div class="col-md-6">
                        <h5>🌍 Asia</h5>
                        <p>🇲🇾 Malaysia | 🇸🇬 Singapore | 🇱🇰 Sri Lanka | 🇧🇩 Bangladesh | 🇮🇳 India | 🇭🇰 Hong
                            Kong |
                            🇵🇰 Pakistan</p>
                    </div>
                </div>
            </section>

            <hr>
            <section class="container">
                <h2 class="text-center">Our Vision</h2>
                <p>We envision a world where owning a quality vehicle is within reach for everyone, regardless of
                    location.
                    Through innovation, integrity, and exceptional service, Bwagen aims to become a household name in
                    the global
                    automotive trading industry.</p>
            </section>

            <hr>
            <section class="container">
                <h2 class="text-center">Our Niche: Simple, Fast, and Reliable</h2>
                <h4>Simple Process</h4>
                <p>We simplify the vehicle purchasing and import process, making it easy for our customers to find and
                    buy their
                    dream car without hassle. Our platform offers comprehensive vehicle details, transparent pricing,
                    and
                    step-by-step guidance through the importation process.</p>
                <h4>Fast Delivery</h4>
                <p>We understand the importance of timely delivery. With our efficient logistics network and experienced
                    shipping partners, we ensure that your vehicle reaches you as quickly as possible, no matter where
                    you are
                    located.</p>
                <h4>Better-Rated Cars at Competitive Rates</h4>
                <p>We carefully source vehicles from trusted auction houses, dealerships, and private sellers in Japan,
                    Germany,
                    Thailand, and the UK. Our expert team inspects each car to ensure it meets the highest quality
                    standards. We
                    offer better-rated vehicles with low mileage and excellent condition—all at competitive prices that
                    fit your
                    budget.</p>
            </section>

            <hr>
            <section class="container">
                <h2 class="text-center">Why Choose Bwagen?</h2>
                <ul class="list-group">
                    <li class="list-group-item">✔ Wide Selection: From compact cars and sedans to SUVs, trucks, and
                        specialty
                        vehicles, we offer a diverse inventory to meet your needs.</li>
                    <li class="list-group-item">✔ Quality Assurance: Every vehicle undergoes a thorough inspection to
                        ensure it
                        meets international standards for safety and performance.</li>
                    <li class="list-group-item">✔ Transparent Pricing: No hidden fees—just honest, competitive pricing.
                    </li>
                    <li class="list-group-item">✔ Global Reach: We deliver vehicles to customers in Asia, Europe,
                        Africa, the
                        Caribbean, and Australasia.</li>
                    <li class="list-group-item">✔ Customer-Centric Support: Our team is available to guide you from
                        vehicle
                        selection to delivery and after-sales service.</li>
                </ul>
            </section>

            <hr>
            <section class="container text-center">
                <h2>Ready to Discover Your Perfect Vehicle?</h2>
                <p>Join the Bwagen family today! Browse our extensive inventory or register for exclusive access to our
                    automobile auctions. With our dedicated team ready to assist you 24/7, we’re here to ensure your
                    car-buying
                    experience is nothing short of exceptional.</p>
            </section>

            <hr>
            <section class="container text-center">
                <h2>Contact Us</h2>
                <p>📧 Email: <a href="mailto:ask@bwagen.com">ask@bwagen.com</a></p>
                <p>📞 Phone: +[Your Phone Number]</p>
                <p>📍 Address: [Your Company Address]</p>
                <p>🕒 Business Hours: Monday – Friday, 9 AM – 6 PM (JST)</p>
                <br>
                <a href="{{ url('contact-us') }}" class="btn btn-primary">📞 Contact Us</a>
                <br>
            </section>
        </div>
        <!-- /container -->
    </div>
    <!-- /SECTION -->

    <!-- FOOTER -->
    @include('site.partials.blog_footer')
    <!-- /FOOTER -->
</body>

</html>
