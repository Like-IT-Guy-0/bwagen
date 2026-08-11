<header id="header">
    <div class=" main-header">
        <div id="topHeader">
            <div class="wrapper">
                <div class="top_nav">
                    <div class="container">
                        <div class="text-left col-lg-8">Call/WhatsApp: <a
                                href="tel:+44 7982 312743">+44 7982-312743</a> | Email: <a
                                href="mailto:ask@bwagen.com">ask@bwagen.com</a> </div>
                        {{-- <div class="text-right col-lg-4">Total Cars In Stock: 108 &nbsp; | &nbsp;Cars Added Today: 250 </div> --}}
                    </div>
                </div>
            </div>
        </div>

        <div id="trueHeader">
            <div class="wrapper">
                <div class="container">
                    <div class="logo"><a href='{{ url('/') }}' id="logo"></a></div>
                    <nav class="menu_main">
                        <div class="navbar yamm navbar-default">
                            <div class="container">
                                <div class="navbar-header">
                                    <div class="navbar-toggle " data-toggle="collapse" data-target="#navbar-collapse-1">
                                        <span></span>
                                        <button type="button"><i class="fa fa-bars"></i></button>
                                    </div>
                                </div>
                                <div id="navbar-collapse-1" class="navbar-collapse collapse pull-right">
                                    <ul class="nav navbar-nav">
                                        <li><a href="{{ url('/') }}" id="lnkUsedCars"
                                                class="{{ $pageName == '' ? 'active' : '' }}">
                                                <img src="{{ asset('web/img/icon-used-car.png') }}"
                                                    alt="used-car" />Home</a></li>
                                        <li><a href="{{ url('/listings') }}" id="lnkHowToBuy"
                                                class="{{ $pageName == 'listings' ? 'active' : '' }}">
                                                <img src="{{ asset('web/img/allcars.png') }}"
                                                    alt="listings" />All Cars</a>
                                        </li>
                                        <li><a href="{{ url('/auction') }}" id="lnkNewCar"
                                                class="{{ $pageName == 'auction' ? 'active' : '' }}">
                                                <img src="{{ asset('web/img/icon-new-car.png') }}" alt="new-car" />New
                                                Car</a></li>
                                        <li><a href="{{ url('/how-to-buy') }}" id="lnkHowToBuy"
                                                class="{{ $pageName == 'how-to-buy' ? 'active' : '' }}">
                                                <img src="{{ asset('web/img/icon-how-to-buy.png') }}"
                                                    alt="how-to-buy" />How to Buy</a>
                                        </li>
                                        <li><a href="{{ url('/blogs') }}" id="lnkHowToBuy"
                                                class="{{ $pageName == 'blogs' ? 'active' : '' }}">
                                                <img src="{{ asset('web/img/icon-blogs.png') }}"
                                                    alt="blogs" />Blogs</a>
                                        </li>
                                        <li><a href="{{ url('/faq') }}" id="lnkFAQs"
                                                class="{{ $pageName == 'faq' ? 'active' : '' }}">
                                                <img src="{{ asset('web/img/icon-faqs.png') }}"
                                                    alt="faqs" />Faqs</a></li>
                                        <li><a href="{{ url('/contact-us') }}" id="lnkContactUs"
                                                class="{{ $pageName == 'contact-us' ? 'active' : '' }}">
                                                <img src="{{ asset('web/img/icon-contact.png') }}"
                                                    alt="contact-us" />Contact</a></li>
                                        <li><a href="{{ url('/about-us') }}" id="lnkAboutUs"
                                                class="{{ $pageName == 'about-us' ? 'active' : '' }}">
                                                <img src="{{ asset('web/img/icon-about.png') }}" alt="about-us" />About
                                                Us</a>
                                        </li>
                                        {{-- <li><a href="{{ url('/auction') }}" id="lnkLoginSignup">
                                                <img src="{{ asset('web/img/icon-login.png') }}" alt="" />Login/Signup</a></li> --}}
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Middle Content Start-------->
    </div>

    <div class="container top-form  ">
        <div class="row">

            <div class="col-md-12 main-header-text center">
                <h1>BUY JAPAN'S HIGH-QUALITY USED AND NEW VEHICLES</h1>
                <h2>Lowest Prices | Fast Service | Safe & Secure</h2>

            </div>

            <form action="{{ url('listings') }}" method="get">
                <div class="col-md-12">
                    <div class="row  home-form">
                        <div class="col-md-4">
                            <select name="make" id="MainContent_ddlMake" class="form-control-KI">
                                <option selected="selected" value="">Make</option>
                                @foreach (makesList() as $make)
                                <option value="{{ $make->id }}" {{ isset($_GET['make']) && $_GET['make'] == $make->id ? 'selected' : '' }}>
                                        {{ strtoupper($make->name) . ' (' . number_format($make->stocks_count) . ')' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <select name="model" id="MainContent_ddlModel" class="form-control-KI">
                                <option value="">Model</option>
                                {{-- @isset($models) --}}
                                @foreach (modelList() as $model)
                                    <option value="{{ $model->id }}" {{ isset($_GET['model']) && $_GET['model'] == $model->id ? 'selected' : '' }}>
                                        {{ strtoupper($model->name) . ' (' . number_format($model->stocks_count) . ')' }}
                                    </option>
                                @endforeach
                                {{-- @endisset --}}
                            </select>
                        </div>

                        <div class="col-md-2">
                            <select name="yearfrom" id="MainContent_ddlYearFrom" class="form-control-KI">
                                <option value="">Year From</option>
                                @php
                                    for ($year = date('Y'); $year >= 1980; $year--) {
                                        echo "<option value=\"$year\" " . (isset($_GET['yearfrom']) && $_GET['yearfrom'] == $year ? 'selected' : '') . ">$year</option>";
                                    }
                                @endphp
                            </select>
                        </div>

                        <div class="col-md-2">
                            <select name="yearto" id="MainContent_ddlYearTo" class="form-control-KI">
                                <option value="">Year to</option>
                                @php
                                    for ($year = date('Y'); $year >= 1980; $year--) {
                                        echo "<option value=\"$year\" " . (isset($_GET['yearto']) && $_GET['yearto'] == $year ? 'selected' : '') . ">$year</option>";
                                    }
                                @endphp
                            </select>
                        </div>

                        <div class="col-md-4">
                            <select name="steering" id="MainContent_ddlSteering" class="form-control-KI">
                                <option value="">Steering</option>
                                @foreach (fieldList('steering') as $str)
                                    <option value="{{ $str->id }}" {{ isset($_GET['steering']) && $_GET['steering'] == $str->id ? 'selected' : '' }}>
                                        {{ strtoupper($str->value) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <select name="body" id="MainContent_ddlbody" class="form-control-KI">
                                <option value="">All Body Styles</option>
                                @foreach (fieldList('body') as $str)
                                    <option value="{{ $str->id }}" {{ isset($_GET['body']) && $_GET['body'] == $str->id ? 'selected' : '' }}>
                                        {{ strtoupper($str->value) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <input name="max_mileage" type="text"
                                placeholder="Max Mileage" maxlength="5"
                                value="{{ isset($_GET['max_mileage']) ? $_GET['max_mileage'] : '' }}"
                                id="MainContent_txtSearch" class="form-control-KI" />
                        </div>

                        <div class="col-md-4">
                            <input name="min_mileage" type="text"
                                placeholder="Min Mileage" maxlength="5"
                                value="{{ isset($_GET['min_mileage']) ? $_GET['min_mileage'] : '' }}"
                                id="MainContent_txtSearch" class="form-control-KI" />
                        </div>

                        <div class="col-md-4">
                            <input name="max_price" type="text"
                                placeholder="Max Price" maxlength="5"
                                value="{{ isset($_GET['max_price']) ? $_GET['max_price'] : '' }}"
                                id="MainContent_txtSearch" class="form-control-KI" />
                        </div>

                        <div class="col-md-4">
                            <input name="min_price" type="text"
                                placeholder="Min Price" maxlength="5"
                                value="{{ isset($_GET['min_price']) ? $_GET['min_price'] : '' }}"
                                id="MainContent_txtSearch" class="form-control-KI" />
                        </div>

                        <div class="col-md-8">
                            <input name="keywords" type="text"
                                placeholder="Ref ID, Chassis No., or Any Keywords" maxlength="50"
                                value="{{ isset($_GET['keywords']) ? $_GET['keywords'] : '' }}"
                                id="MainContent_txtSearch" class="form-control-KI" />
                        </div>

                        <div class="col-md-12">
                            <button id="MainContent_lbSearch" class=" KI-btn" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</header>
