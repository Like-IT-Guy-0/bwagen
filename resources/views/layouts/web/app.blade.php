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
            color: #dbe6f2 !important;
            font-weight: 500 !important;
        }

        .error {
            color: #d51c2e !important;
            font-weight: 600 !important;
        }

        .processing-spinner {
            top: 0% !important;
            background-color: rgba(7, 27, 43, 0.85);
            position: fixed;
            width: 100%;
            height: 100%;
            z-index: 2000;
            opacity: 0.90;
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
    <!-- Scroll progress & back-to-top -->
    <div id="bw-progress" aria-hidden="true"></div>
    <button id="bw-top" type="button" aria-label="Back to top"><i class="fa fa-chevron-up" aria-hidden="true"></i></button>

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
                <h1 style="margin-left: 40%;margin-top: 0%;color:#ffffff;">Please Wait...</h1>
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

    @include('site.partials._site-ai-assistant')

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

    <!-- Whatsapp (hidden) -->
    {{--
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
            phoneNumber: '923408376090',
            welcomeMessage: 'Welcome to Bwagen!',
            prefillMessages: 'I am looking for:',
            replyOptions: 'Support Assitance,Billing & Payment Queries,Inquiry Queries'
        })"
    >
    </script>
    --}}

    <script type="text/javascript">
        (function () {
            var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var doc = document.documentElement;
            var progress = document.getElementById('bw-progress');
            var topBtn = document.getElementById('bw-top');
            var trueHeader = document.getElementById('trueHeader');
            var topHeader = document.getElementById('topHeader');
            var spacer = null;
            var ticking = false;

            function update() {
                ticking = false;
                var y = window.pageYOffset || doc.scrollTop;
                var max = doc.scrollHeight - window.innerHeight;
                if (progress) progress.style.transform = 'scaleX(' + (max > 0 ? Math.min(y / max, 1) : 0) + ')';
                if (topBtn) topBtn.classList.toggle('bw-show', y > 600);
                if (trueHeader && topHeader) {
                    var stuck = y > topHeader.offsetHeight + 10;
                    if (stuck && !trueHeader.classList.contains('is-stuck')) {
                        spacer = document.createElement('div');
                        spacer.style.height = trueHeader.offsetHeight + 'px';
                        trueHeader.parentNode.insertBefore(spacer, trueHeader);
                        trueHeader.classList.add('is-stuck');
                    } else if (!stuck && trueHeader.classList.contains('is-stuck')) {
                        trueHeader.classList.remove('is-stuck');
                        if (spacer && spacer.parentNode) spacer.parentNode.removeChild(spacer);
                        spacer = null;
                    }
                }
            }

            function onScroll() {
                if (!ticking) {
                    ticking = true;
                    window.requestAnimationFrame(update);
                }
            }

            window.addEventListener('scroll', onScroll, { passive: true });
            window.addEventListener('resize', onScroll);
            update();

            if (topBtn) topBtn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
            });

            if (reduce) return;

            doc.classList.add('bw-js');
            var targets = document.querySelectorAll('.list-grid, .list-list, .bwl-card, .popular-brands a, .body-type a, .support-card, h2.heading-large, .heading-gray-large, .quote-box, .sidebar-from-box');
            if ('IntersectionObserver' in window && targets.length) {
                var perParent = new Map();
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;
                        var el = entry.target;
                        io.unobserve(el);
                        el.classList.add('bw-in');
                        var delay = parseFloat(el.style.transitionDelay) || 0;
                        window.setTimeout(function () {
                            el.classList.remove('bw-reveal', 'bw-in');
                            el.style.transitionDelay = '';
                        }, 750 + delay * 1000);
                    });
                }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });
                Array.prototype.forEach.call(targets, function (el) {
                    var p = el.parentNode;
                    var i = perParent.get(p) || 0;
                    perParent.set(p, i + 1);
                    el.style.transitionDelay = (i % 4) * 0.08 + 's';
                    el.classList.add('bw-reveal');
                    io.observe(el);
                });
            } else {
                doc.classList.remove('bw-js');
            }

            var stat = document.querySelector('h3.heading-blue');
            if (stat && 'IntersectionObserver' in window) {
                var m = stat.textContent.match(/([\d,]+)/);
                if (m) {
                    var target = parseInt(m[1].replace(/,/g, ''), 10);
                    var prefix = stat.textContent.slice(0, m.index);
                    var suffix = stat.textContent.slice(m.index + m[1].length);
                    var cio = new IntersectionObserver(function (entries) {
                        if (!entries[0].isIntersecting) return;
                        cio.disconnect();
                        var t0 = null;
                        function step(ts) {
                            if (!t0) t0 = ts;
                            var p = Math.min((ts - t0) / 1400, 1);
                            var eased = 1 - Math.pow(1 - p, 3);
                            stat.textContent = prefix + Math.round(target * eased).toLocaleString('en-US') + suffix;
                            if (p < 1) window.requestAnimationFrame(step);
                        }
                        window.requestAnimationFrame(step);
                    }, { threshold: 0.4 });
                    cio.observe(stat);
                }
            }
        })();
    </script>
</body>

</html>
