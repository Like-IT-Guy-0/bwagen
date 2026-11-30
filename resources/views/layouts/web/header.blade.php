<header id="header">
    <div class="main-header bw-hero--video">
        <video class="bw-hero-video" autoplay muted loop playsinline preload="metadata"
            aria-hidden="true" tabindex="-1"
            poster="{{ asset('web/img/header.jpg') }}">
            <source src="{{ asset('web/video/header-hero.mp4') }}" type="video/mp4">
        </video>
        {{-- Drop the clip before it downloads for narrow screens and reduced-motion visitors;
             custom.css restores the static header.jpg layer in both cases. --}}
        <script>
            (function () {
                var v = document.querySelector('.bw-hero-video');
                if (v && (window.matchMedia('(prefers-reduced-motion: reduce)').matches || window.innerWidth < 768)) {
                    v.parentNode.removeChild(v);
                }
            })();
        </script>
        <div id="topHeader">
            <div class="wrapper">
                <div class="top_nav">
                    <div class="container">
                        <div class="text-left col-lg-8"><i class="fa fa-whatsapp top-ico"></i>Call/WhatsApp: <a
                                href="tel:+92 3408 376090">+92 3408-376090</a> &nbsp;|&nbsp; <i class="fa fa-envelope-o top-ico"></i>Email: <a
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
                                                <i class="fa fa-home nav-ico" aria-hidden="true"></i>Home</a></li>
                                        <li><a href="{{ url('/listings') }}" id="lnkHowToBuy"
                                                class="{{ $pageName == 'listings' ? 'active' : '' }}">
                                                <i class="fa fa-car nav-ico" aria-hidden="true"></i>All Cars</a>
                                        </li>
                                        <li><a href="{{ url('/auction') }}" id="lnkNewCar"
                                                class="{{ $pageName == 'auction' ? 'active' : '' }}">
                                                <i class="fa fa-star nav-ico" aria-hidden="true"></i>New
                                                Car</a></li>
                                        <li><a href="{{ url('/how-to-buy') }}" id="lnkHowToBuy"
                                                class="{{ $pageName == 'how-to-buy' ? 'active' : '' }}">
                                                <i class="fa fa-shopping-cart nav-ico" aria-hidden="true"></i>How to Buy</a>
                                        </li>
                                        <li><a href="{{ url('/blogs') }}" id="lnkHowToBuy"
                                                class="{{ $pageName == 'blogs' ? 'active' : '' }}">
                                                <i class="fa fa-newspaper-o nav-ico" aria-hidden="true"></i>Blogs</a>
                                        </li>
                                        <li><a href="{{ url('/faq') }}" id="lnkFAQs"
                                                class="{{ $pageName == 'faq' ? 'active' : '' }}">
                                                <i class="fa fa-question-circle nav-ico" aria-hidden="true"></i>Faqs</a></li>
                                        <li><a href="{{ url('/contact-us') }}" id="lnkContactUs"
                                                class="{{ $pageName == 'contact-us' ? 'active' : '' }}">
                                                <i class="fa fa-envelope nav-ico" aria-hidden="true"></i>Contact</a></li>
                                        <li><a href="{{ url('/about-us') }}" id="lnkAboutUs"
                                                class="{{ $pageName == 'about-us' ? 'active' : '' }}">
                                                <i class="fa fa-info-circle nav-ico" aria-hidden="true"></i>About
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

            <form action="{{ url('listings') }}" method="get" class="bw-search-form">
                <div class="col-md-12">
                    <div class="row home-form bw-search-panel">
                        <div class="bw-sp-head">
                            <div>
                                <p class="bw-sp-kicker"><i class="fa fa-car" aria-hidden="true"></i> Stock search</p>
                                <h3 class="bw-sp-title">Find your car</h3>
                            </div>
                            @if (count(request()->query()) > 0)
                                <a class="bw-sp-reset" href="{{ url('/listings') }}">
                                    <i class="fa fa-undo" aria-hidden="true"></i> Clear filters
                                </a>
                            @endif
                        </div>

                        <div class="bw-sp-grid">
                            <div class="bw-sp-field bw-sp-col-4">
                                <label for="MainContent_ddlMake">Make</label>
                                <select name="make" id="MainContent_ddlMake" class="form-control-KI">
                                    <option selected="selected" value="">All makes</option>
                                    @foreach (makesList() as $make)
                                        <option value="{{ $make->id }}" {{ isset($_GET['make']) && $_GET['make'] == $make->id ? 'selected' : '' }}>{{ strtoupper($make->name) . ' (' . number_format($make->stocks_count) . ')' }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="bw-sp-field bw-sp-col-4">
                                <label for="MainContent_ddlModel">Model</label>
                                <select name="model" id="MainContent_ddlModel" class="form-control-KI">
                                    <option value="">All models</option>
                                    @foreach (modelList() as $model)
                                        <option value="{{ $model->id }}" {{ isset($_GET['model']) && $_GET['model'] == $model->id ? 'selected' : '' }}>{{ strtoupper($model->name) . ' (' . number_format($model->stocks_count) . ')' }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="bw-sp-field bw-sp-col-2">
                                <label for="MainContent_ddlYearFrom">Year from</label>
                                <select name="yearfrom" id="MainContent_ddlYearFrom" class="form-control-KI">
                                    <option value="">Any</option>
                                    @php
                                        for ($year = date('Y'); $year >= 1980; $year--) {
                                            echo "<option value=\"$year\" " . (isset($_GET['yearfrom']) && $_GET['yearfrom'] == $year ? 'selected' : '') . ">$year</option>";
                                        }
                                    @endphp
                                </select>
                            </div>

                            <div class="bw-sp-field bw-sp-col-2">
                                <label for="MainContent_ddlYearTo">Year to</label>
                                <select name="yearto" id="MainContent_ddlYearTo" class="form-control-KI">
                                    <option value="">Any</option>
                                    @php
                                        for ($year = date('Y'); $year >= 1980; $year--) {
                                            echo "<option value=\"$year\" " . (isset($_GET['yearto']) && $_GET['yearto'] == $year ? 'selected' : '') . ">$year</option>";
                                        }
                                    @endphp
                                </select>
                            </div>

                            <div class="bw-sp-field bw-sp-col-3">
                                <label for="MainContent_ddlSteering">Steering</label>
                                <select name="steering" id="MainContent_ddlSteering" class="form-control-KI">
                                    <option value="">Any steering</option>
                                    @foreach (fieldList('steering') as $str)
                                        <option value="{{ $str->id }}" {{ isset($_GET['steering']) && $_GET['steering'] == $str->id ? 'selected' : '' }}>{{ strtoupper($str->value) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="bw-sp-field bw-sp-col-3">
                                <label for="MainContent_ddlbody">Body style</label>
                                <select name="body" id="MainContent_ddlbody" class="form-control-KI">
                                    <option value="">All body styles</option>
                                    @foreach (fieldList('body') as $str)
                                        <option value="{{ $str->id }}" {{ isset($_GET['body']) && $_GET['body'] == $str->id ? 'selected' : '' }}>{{ strtoupper($str->value) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="bw-sp-field bw-sp-col-3">
                                <label for="MainContent_txtMinMileage">Min mileage (km)</label>
                                <input name="min_mileage" type="text" inputmode="numeric" maxlength="5"
                                    placeholder="No minimum"
                                    value="{{ isset($_GET['min_mileage']) ? $_GET['min_mileage'] : '' }}"
                                    id="MainContent_txtMinMileage" class="form-control-KI" />
                            </div>

                            <div class="bw-sp-field bw-sp-col-3">
                                <label for="MainContent_txtMaxMileage">Max mileage (km)</label>
                                <input name="max_mileage" type="text" inputmode="numeric" maxlength="5"
                                    placeholder="No maximum"
                                    value="{{ isset($_GET['max_mileage']) ? $_GET['max_mileage'] : '' }}"
                                    id="MainContent_txtMaxMileage" class="form-control-KI" />
                            </div>

                            <div class="bw-sp-field bw-sp-col-3">
                                <label for="MainContent_txtMinPrice">Min price ({{ config('global.amount_currency') }})</label>
                                <input name="min_price" type="text" inputmode="numeric" maxlength="9"
                                    placeholder="No minimum"
                                    value="{{ isset($_GET['min_price']) ? $_GET['min_price'] : '' }}"
                                    id="MainContent_txtMinPrice" class="form-control-KI" />
                            </div>

                            <div class="bw-sp-field bw-sp-col-3">
                                <label for="MainContent_txtMaxPrice">Max price ({{ config('global.amount_currency') }})</label>
                                <input name="max_price" type="text" inputmode="numeric" maxlength="9"
                                    placeholder="No maximum"
                                    value="{{ isset($_GET['max_price']) ? $_GET['max_price'] : '' }}"
                                    id="MainContent_txtMaxPrice" class="form-control-KI" />
                            </div>

                            <div class="bw-sp-field bw-sp-col-6">
                                <label for="MainContent_txtKeywords">Keywords</label>
                                <div class="bw-sp-iconwrap">
                                    <i class="fa fa-keyboard-o" aria-hidden="true"></i>
                                    <input name="keywords" type="text" maxlength="50"
                                        placeholder="Ref ID, Chassis No., or Any Keywords"
                                        value="{{ isset($_GET['keywords']) ? $_GET['keywords'] : '' }}"
                                        id="MainContent_txtKeywords" class="form-control-KI" />
                                </div>
                            </div>
                        </div>

                        <div class="bw-sp-foot">
                            <p class="bw-sp-note">
                                <i class="fa fa-question-circle-o" aria-hidden="true"></i>
                                Filters combine — leave a field on “All” or “Any” to widen the search.
                            </p>
                            <button id="MainContent_lbSearch" class="KI-btn bw-sp-btn" type="submit">
                                <i class="fa fa-search" aria-hidden="true"></i> Search cars
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</header>

@push('page-scripts')
    <script type="text/javascript">
        (function () {
            var jq = window.BWJQ;

            if (!jq || !jq.fn || !jq.fn.select2) {
                return;
            }

            jq(function () {
                jq('.bw-search-panel select.form-control-KI').each(function () {
                    var sel = jq(this);

                    if (sel.hasClass('select2-hidden-accessible')) {
                        return;
                    }

                    sel.select2({
                        width: '100%',
                        containerCssClass: 'bw-sp-select2',
                        dropdownCssClass: 'bw-sp-select2-drop',
                        minimumResultsForSearch: sel.children('option').length > 8 ? 8 : Infinity
                    });
                });
            });
        })();
    </script>
@endpush
