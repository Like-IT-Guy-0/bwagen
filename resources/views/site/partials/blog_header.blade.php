<style>
    .processing-spinner {
        top: 0% !important;
        background-color: #c76d77d9;
        position: fixed;
        width: 100%;
        height: 100%;
        z-index: 2000;
        opacity: 0.70;
    }
</style>

<head>
    <!-- SweetAlert2 css -->
    <link rel="stylesheet" href="{{ asset('assets/css/sweetalert2.min.css') }}">
    <link rel="icon" type="image/x-icon" href="{{asset('favicon.png')}}">
</head>

<header id="header">
    <!-- NAV -->
    <div id="nav">
        <!-- Top Nav -->
        <div id="nav-top">
            <div class="container">
                <!-- social -->
                <ul class="nav-social">
                    <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                    <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                    <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                    <li><a href="#"><i class="fa fa-instagram"></i></a></li>
                </ul>
                <!-- /social -->

                <!-- logo -->
                <div class="nav-logo">
                    <a href="{{url('/blogs')}}" class="logo"><img
                            src="{{ asset('viewly_assets/dist/img/AdminLTELogo.png') }}" alt="logo"></a>
                </div>
                <!-- /logo -->

                <!-- search & aside toggle -->
                <div class="nav-btns">
                    <button class="aside-btn"><i class="fa fa-bars"></i></button>
                    <button class="search-btn"><i class="fa fa-search"></i></button>
                    <div id="nav-search">
                        <form method="GET" action="{{url('blogs_search')}}">
                            <input class="input" name="search" placeholder="Enter your search...">
                            <br><hr>
                            <button type="submit" class="btn btn-block btn-danger">Search</button>
                        </form>
                        <button class="nav-close search-close">
                            <span></span>
                        </button>
                    </div>
                </div>
                <!-- /search & aside toggle -->
            </div>
        </div>
        <!-- /Top Nav -->

        <!-- Main Nav -->
        <div id="nav-bottom">
            <div class="container">
                <!-- nav -->
                <ul class="nav-menu">
                    <li>
                        <a href="{{ url('/') }}" id="lnkUsedCars"
                            class="{{ $pageName == '' ? 'active' : '' }}">Home</a>
                    </li>
                    <li>
                        <a href="{{ url('/listings') }}" id="lnkHowToBuy"
                            class="{{ $pageName == 'listings' ? 'active' : '' }}">All Cars</a>
                    </li>
                    <li>
                        <a href="{{ url('/auction') }}" id="lnkNewCar"
                            class="{{ $pageName == 'auction' ? 'active' : '' }}">New Car</a>
                    </li>
                    <li>
                        <a href="{{ url('/how-to-buy') }}" id="lnkHowToBuy"
                            class="{{ $pageName == 'how-to-buy' ? 'active' : '' }}">How to Buy</a>
                    </li>
                    <li>
                        <a href="{{ url('/blogs') }}" id="lnkHowToBuy"
                            class="{{ $pageName == 'blogs' ? 'active' : '' }}">Blogs</a>
                    </li>
                    <li>
                        <a href="{{ url('/faq') }}" id="lnkFAQs"
                            class="{{ $pageName == 'faq' ? 'active' : '' }}">Faqs</a>
                    </li>
                    <li>
                        <a href="{{ url('/contact-us') }}" id="lnkContactUs"
                            class="{{ $pageName == 'contact-us' ? 'active' : '' }}">Contact</a>
                    </li>
                    <li>
                        <a href="{{ url('/about-us') }}" id="lnkAboutUs"
                            class="{{ $pageName == 'about-us' ? 'active' : '' }}">About Us</a>
                    </li>
                </ul>
                <!-- /nav -->
            </div>
        </div>
        <!-- /Main Nav -->

        <!-- Aside Nav -->
        <div id="nav-aside">
            <ul class="nav-aside-menu">
                <li>
                    <a href="{{ url('/') }}" id="lnkUsedCars"
                        class="{{ $pageName == '' ? 'active' : '' }}">Home</a>
                </li>
                <li>
                    <a href="{{ url('/listings') }}" id="lnkHowToBuy"
                        class="{{ $pageName == 'listings' ? 'active' : '' }}">All Cars</a>
                </li>
                <li>
                    <a href="{{ url('/auction') }}" id="lnkNewCar"
                        class="{{ $pageName == 'auction' ? 'active' : '' }}">New Car</a>
                </li>
                <li>
                    <a href="{{ url('/how-to-buy') }}" id="lnkHowToBuy"
                        class="{{ $pageName == 'how-to-buy' ? 'active' : '' }}">How to Buy</a>
                </li>
                <li>
                    <a href="{{ url('/blogs') }}" id="lnkHowToBuy"
                        class="{{ $pageName == 'blogs' ? 'active' : '' }}">Blogs</a>
                </li>
                <li>
                    <a href="{{ url('/faq') }}" id="lnkFAQs"
                        class="{{ $pageName == 'faq' ? 'active' : '' }}">Faqs</a>
                </li>
                <li>
                    <a href="{{ url('/contact-us') }}" id="lnkContactUs"
                        class="{{ $pageName == 'contact-us' ? 'active' : '' }}">Contact</a>
                </li>
                <li>
                    <a href="{{ url('/about-us') }}" id="lnkAboutUs"
                        class="{{ $pageName == 'about-us' ? 'active' : '' }}">About Us</a>
                </li>
            </ul>
            <button class="nav-close nav-aside-close"><span></span></button>
        </div>
        <!-- /Aside Nav -->
    </div>
    <!-- /NAV -->
</header>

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
