@extends('layouts.web.app')

@section('OptionalCSS')
    <style>
        .bwq-section {
            margin: 46px 0 26px;
            scroll-margin-top: 96px;
        }

        .bwq-card {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: 34px;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 20px;
            background: var(--bw-navy-gradient);
            box-shadow: 0 24px 60px rgba(7, 27, 43, .2);
        }

        .bwq-card::before {
            position: absolute;
            z-index: -1;
            top: -260px;
            right: -180px;
            width: 460px;
            height: 460px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(227, 30, 37, .2), transparent 68%);
            content: "";
        }

        .bwq-header {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            margin-bottom: 26px;
            padding-bottom: 26px;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
        }

        .bwq-icon {
            display: grid;
            flex: 0 0 54px;
            width: 54px;
            height: 54px;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 15px;
            background: rgba(227, 30, 37, .18);
            color: #fff;
            font-size: 23px;
        }

        .bwq-heading {
            min-width: 0;
        }

        .bwq-eyebrow {
            color: var(--bw-amber-soft);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .bwq-heading h2 {
            margin: 2px 0 6px;
            color: #fff;
            font-size: 34px;
            font-weight: 800;
            letter-spacing: .6px;
            line-height: 1.1;
            text-transform: uppercase;
        }

        .bwq-heading p {
            max-width: 650px;
            margin: 0;
            color: #c4d2df;
            font-size: 14.5px;
            line-height: 1.55;
        }

        .bwq-badge {
            display: inline-flex;
            flex-shrink: 0;
            align-items: center;
            gap: 7px;
            margin-left: auto;
            padding: 8px 12px;
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 999px;
            background: rgba(255, 255, 255, .06);
            color: #e7eef6;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .bwq-badge i {
            color: var(--bw-amber-soft);
        }

        .bwq-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 18px 16px;
        }

        .bwq-field {
            min-width: 0;
        }

        .bwq-field--third {
            grid-column: span 2;
        }

        .bwq-field--wide {
            grid-column: span 4;
        }

        .bwq-field--full {
            grid-column: 1 / -1;
        }

        .bwq-field label {
            display: block;
            margin: 0 0 7px;
            color: #e6edf5;
            font-size: 13px;
            font-weight: 600;
        }

        .bwq-required {
            margin-left: 4px;
            color: var(--bw-amber-soft);
        }

        .bwq-form .form-control-KI {
            height: 50px;
            margin: 0;
            padding: 0 14px;
            border: 1px solid #3b536b;
            border-radius: 9px;
            background-color: #fff;
            color: var(--bw-ink);
            font-size: 15px;
            box-shadow: 0 1px 2px rgba(7, 27, 43, .12);
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .bwq-form .form-control-KI::placeholder {
            color: #8799aa;
        }

        .bwq-form .form-control-KI:hover {
            border-color: #617a91;
        }

        .bwq-form .form-control-KI:focus {
            border-color: var(--bw-red);
            outline: none;
            box-shadow: 0 0 0 3px rgba(227, 30, 37, .2);
        }

        .bwq-form textarea.form-control-KI {
            height: auto;
            min-height: 132px;
            padding-top: 12px;
            padding-bottom: 12px;
            line-height: 1.55;
            resize: vertical;
        }

        .bwq-form .form-control-KI.is-invalid,
        .bwq-select2.select2-selection--single.is-invalid {
            border-color: #ff7b86;
            box-shadow: 0 0 0 3px rgba(255, 92, 108, .18);
        }

        .bwq-phone .iti {
            width: 100%;
        }

        .bwq-phone #quote-phone {
            padding-left: 88px;
        }

        .bwq-field .select2-container {
            display: block;
            max-width: 100%;
        }

        .bwq-select2.select2-selection--single {
            height: 50px;
            border: 1px solid #3b536b;
            border-radius: 9px;
            background: #fff;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .bwq-field .select2-container--focus .bwq-select2,
        .bwq-field .select2-container--open .bwq-select2 {
            border-color: var(--bw-red);
            box-shadow: 0 0 0 3px rgba(227, 30, 37, .2);
        }

        .bwq-select2.select2-selection--single .select2-selection__rendered {
            padding-left: 14px;
            padding-right: 34px;
            color: var(--bw-ink);
            font-family: 'Barlow', 'Open Sans', sans-serif;
            font-size: 15px;
            line-height: 48px;
        }

        .bwq-select2.select2-selection--single .select2-selection__placeholder {
            color: #8799aa;
        }

        .bwq-select2.select2-selection--single .select2-selection__arrow {
            top: 1px;
            right: 2px;
            width: 32px;
            height: 48px;
        }

        .bwq-select2-drop.select2-dropdown {
            border: 1px solid #c9d4e0;
            border-radius: 10px;
            overflow: hidden;
            font-family: 'Barlow', 'Open Sans', sans-serif;
            box-shadow: 0 18px 40px rgba(7, 27, 43, .22);
        }

        .bwq-select2-drop.select2-dropdown .select2-results__option {
            padding: 9px 13px;
            color: var(--bw-text);
            font-size: 14px;
        }

        .bwq-select2-drop.select2-dropdown .select2-results__option[aria-selected="true"] {
            background: #eef3f9;
            color: var(--bw-navy-700);
            font-weight: 600;
        }

        .bwq-select2-drop.select2-dropdown .select2-results__option--highlighted,
        .bwq-select2-drop.select2-dropdown .select2-results__option--highlighted[aria-selected="true"] {
            background: var(--bw-navy-700);
            color: #fff;
        }

        .bwq-select2-drop.select2-dropdown .select2-search--dropdown {
            padding: 9px 10px;
            border-bottom: 1px solid var(--bw-line);
        }

        .bwq-select2-drop.select2-dropdown .select2-search__field {
            width: 100%;
            height: 36px;
            padding: 0 11px;
            border: 1px solid #c9d4e0;
            border-radius: 8px;
            color: var(--bw-ink);
            font-family: 'Barlow', 'Open Sans', sans-serif;
            font-size: 14px;
        }

        .bwq-select2-drop.select2-dropdown .select2-search__field:focus {
            border-color: var(--bw-red);
            outline: none;
            box-shadow: 0 0 0 3px rgba(227, 30, 37, .14);
        }

        .bwq-error {
            margin-top: 6px;
            color: #ffd5d9;
            font-size: 12.5px;
            font-weight: 500;
            line-height: 1.4;
        }

        .bwq-captcha {
            min-height: 78px;
            margin-top: 22px;
        }

        .bwq-captcha > div {
            max-width: 100%;
        }

        .bwq-form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-top: 22px;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, .1);
        }

        .bwq-form-meta {
            min-width: 0;
        }

        .bwq-required-note {
            margin: 0;
            color: #b8c8d7;
            font-size: 12.5px;
        }

        .bwq-required-note span {
            color: var(--bw-amber-soft);
        }

        .bwq-form-status {
            min-height: 20px;
            margin: 6px 0 0;
            color: #dce7f1;
            font-size: 13px;
        }

        .bwq-submit {
            display: inline-flex;
            flex-shrink: 0;
            min-width: 220px;
            min-height: 50px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 24px;
            border: 0;
            cursor: pointer;
            white-space: nowrap;
        }

        .bwq-submit i {
            margin: 0;
        }

        .bwq-submit:focus-visible {
            outline: 3px solid var(--bw-amber-soft);
            outline-offset: 3px;
        }

        .bwq-submit:disabled {
            cursor: wait;
            opacity: .7;
            box-shadow: none;
            transform: none;
        }

        @media (max-width: 900px) {
            .bwq-card {
                padding: 28px;
            }

            .bwq-header {
                flex-wrap: wrap;
            }

            .bwq-badge {
                margin-left: 72px;
            }
        }

        @media (max-width: 700px) {
            .bwq-section {
                margin-top: 32px;
            }

            .bwq-card {
                padding: 24px 20px;
                border-radius: 16px;
            }

            .bwq-header {
                gap: 14px;
                margin-bottom: 22px;
                padding-bottom: 22px;
            }

            .bwq-icon {
                flex-basis: 46px;
                width: 46px;
                height: 46px;
                border-radius: 13px;
                font-size: 20px;
            }

            .bwq-heading h2 {
                font-size: 29px;
            }

            .bwq-badge {
                margin-left: 60px;
            }

            .bwq-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }

            .bwq-field--third,
            .bwq-field--wide,
            .bwq-field--full {
                grid-column: auto;
            }

            .bwq-form-footer {
                align-items: stretch;
                flex-direction: column;
            }

            .bwq-submit {
                width: 100%;
            }
        }

        @media (max-width: 380px) {
            .bwq-card {
                padding: 20px 14px;
            }

            .bwq-badge {
                margin-left: 0;
            }

            .bwq-captcha {
                height: 74px;
                overflow: hidden;
            }

            .bwq-captcha > div {
                transform: scale(.84);
                transform-origin: left top;
            }
        }
    </style>
@endsection

@section('content')
    @php
        // stocks.images is a MySQL JSON column, so it always comes back as '["a", "b"]'.
        $gallery = json_decode($data->images);
        $gallery = is_array($gallery) ? $gallery : [];
        $slides = array_values(array_filter(array_merge([$data->title_image], $gallery)));
        $slideCount = count($slides);
        $carTitle = trim(($data->make->name ?? 'Unknown Make') . ' ' . ($data->model->name ?? 'Unknown Model'));
        $features = is_array($standard_features) ? $standard_features : [];
        $refId = strtoupper(substr($data->id, 0, 6));
        // 6 of the 86 stocks have no engine displacement; those cells must not render.
        $engine = trim((string) $data->engine_stock);
        $baseCurrency = strtoupper((string) config('global.amount_currency', 'USD'));
        $usdRate = getUsdExchangeRate();
        $usdPrice = convertPriceToUsd($data->price);
        $stripCells = array_values(array_filter([
            ['Mileage', number_format($data->mileage) . ' km'],
            $engine !== '' ? ['Engine', $engine . ' cc'] : null,
            ['Fuel', $data->ffuel->value ?? ''],
            ['Gearbox', $data->ftransmission->value ?? ''],
            ['Drive', $data->fdrive->value ?? ''],
        ]));
    @endphp

    <section class="bwd-band">
        <div class="container">
            <nav class="bwd-crumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <i class="fa fa-angle-right" aria-hidden="true"></i>
                <a href="{{ url('/listings') }}">All cars</a>
                <i class="fa fa-angle-right" aria-hidden="true"></i>
                <span>{{ $carTitle }}</span>
            </nav>

            <div class="bwd-band-id">
                <h1 class="bwd-title">{{ $carTitle }} <span>{{ $data->registration_year ?: 'N/A' }}</span></h1>
                <p class="bwd-ref">
                    Ref. {{ $refId }}
                    <i class="fa fa-circle" aria-hidden="true"></i>
                    Chassis {{ $data->chassis_number }}
                    @if ($data->fcountry->value ?? '')
                        <i class="fa fa-circle" aria-hidden="true"></i>
                        {{ $data->fcountry->value }}
                    @endif
                </p>
            </div>

            <ul class="bwd-strip">
                @foreach ($stripCells as $cell)
                    <li><span>{{ $cell[0] }}</span><strong>{{ $cell[1] }}</strong></li>
                @endforeach
            </ul>
        </div>
    </section>

    <div class="container bwd-page" id="vechile-detail-page">
        <div class="bwd-grid">
            <div class="bwd-media">
                <div class="bwd-stage">
                    <img id="bwdStage" class="bwd-stage-img"
                        src="{{ asset('uploads/stock/images/' . $slides[0]) }}"
                        alt="{{ $carTitle }} — photo 1 of {{ $slideCount }}" />

                    @if ($slideCount > 1)
                        <button type="button" class="bwd-arrow bwd-arrow-prev" aria-label="Previous photo">
                            <i class="fa fa-angle-left" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="bwd-arrow bwd-arrow-next" aria-label="Next photo">
                            <i class="fa fa-angle-right" aria-hidden="true"></i>
                        </button>
                        <span class="bwd-counter"><span id="bwdIndex">1</span> / {{ $slideCount }}</span>
                    @endif

                    @if ($data->fstock_action->value ?? false)
                        <span class="bwd-flag">{{ strtoupper($data->fstock_action->value) }}</span>
                    @endif
                </div>

                @if ($slideCount > 1)
                    <div class="bwd-thumbs" role="tablist" aria-label="Photo thumbnails">
                        @foreach ($slides as $i => $slide)
                            <button type="button" role="tab" class="bwd-thumb{{ $i === 0 ? ' is-active' : '' }}"
                                data-index="{{ $i }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                                aria-label="Photo {{ $i + 1 }} of {{ $slideCount }}">
                                <img src="{{ asset('uploads/stock/images/' . $slide) }}" alt=""
                                    loading="{{ $i < 4 ? 'eager' : 'lazy' }}" />
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <aside class="bwd-summary">
                <div class="bwd-price">
                    <span class="bwd-price-label">Current price</span>
                    <strong class="bwd-price-value">
                        USD {{ number_format($usdPrice) }}
                    </strong>
                    <span class="bwd-price-term">FOB</span>
                    @if ($baseCurrency !== 'USD')
                        <p class="bwd-price-note" style="margin-top:6px;margin-bottom:4px;font-weight:600;color:#14283a;">
                            {{ $baseCurrency }} {{ number_format($data->price) }}
                            <span style="font-weight:400;color:#5d7287;">(1 USD &approx; {{ number_format($usdRate, 2) }} {{ $baseCurrency }})</span>
                        </p>
                    @endif
                    <p class="bwd-price-note">
                        FOB is the price of this car at the Japanese port. Ocean freight, insurance and
                        your country's customs duty are quoted separately — calculate your landed cost below.
                    </p>
                </div>

                <div class="bwd-actions">
                    <a class="bwd-cta KI-btn" href="#divDetails">
                        <i class="fa fa-envelope-o" aria-hidden="true"></i> Get a price quote
                    </a>
                    <a class="bwd-cta-landed" href="#ice-widget"
                        onclick="var el=document.getElementById('ice-widget'); if(el){el.scrollIntoView({behavior:'smooth', block:'start'});} return false;">
                        <i class="fa fa-calculator" aria-hidden="true"></i> Calculate landed cost
                    </a>
                    <a class="bwd-cta-landed bwd-cta-ai" href="#vai-widget"
                        onclick="var el=document.getElementById('vai-widget'); if(el){el.scrollIntoView({behavior:'smooth', block:'start'});} var i=document.getElementById('vai-input'); if(i){setTimeout(function(){i.focus();}, 600);} return false;">
                        <i class="fa fa-comments" aria-hidden="true"></i> Ask AI about this vehicle
                    </a>
                    <a class="bwd-alt" href="{{ url('/contact-us') }}">
                        <i class="fa fa-question-circle-o" aria-hidden="true"></i> How buying works
                    </a>
                </div>

                <h2 class="bwd-sub">Stock details</h2>
                <dl class="bwd-specs">
                    <div><dt>Ref. No.</dt><dd>{{ $refId }}</dd></div>
                    <div><dt>Chassis No.</dt><dd>{{ $data->chassis_number }}</dd></div>
                    <div><dt>Engine size</dt><dd>{{ $engine !== '' ? $engine . ' cc' : '—' }}</dd></div>
                    <div><dt>Mileage</dt><dd>{{ number_format($data->mileage) }} km</dd></div>
                    <div><dt>Location</dt><dd>{{ strtoupper($data->fcountry->value ?? '—') }}</dd></div>
                    <div><dt>Package</dt><dd>{{ $data->package->name }}</dd></div>
                    <div><dt>Drive</dt><dd>{{ $data->fdrive->value ?? '—' }}</dd></div>
                    <div><dt>Transmission</dt><dd>{{ $data->ftransmission->value ?? '—' }}</dd></div>
                    <div><dt>Steering</dt><dd>{{ $data->fsteering->value ?? '—' }}</dd></div>
                    <div><dt>Fuel</dt><dd>{{ $data->ffuel->value ?? '—' }}</dd></div>
                    <div><dt>Ext. colour</dt><dd>{{ $data->fcolor->value ?? '—' }}</dd></div>
                    <div><dt>Seats / Doors</dt><dd>{{ $data->seats }} / {{ $data->doors }}</dd></div>
                    <div><dt>Registration</dt><dd>{{ $data->registration_year . ' / ' . $data->registration_month }}</dd></div>
                    <div><dt>Manufacture</dt><dd>{{ $data->manufacture_year . ' / ' . $data->manufacture_month }}</dd></div>
                    <div><dt>Weight</dt><dd>{{ number_format($data->weight) }} kg</dd></div>
                </dl>
            </aside>
        </div>

        <section class="bwd-feats">
            <div class="bwd-feats-head">
                <h2 class="bwd-sub">Accessories &amp; options</h2>
                <span class="bwd-feats-count">
                    {{ count(array_filter($features)) }} of 36 fitted
                </span>
            </div>

            @php
                $optionGroups = [
                    [['cd_player', 'CD Player'], ['power_steering', 'Power Steering'], ['airbag', 'Airbag'],
                        ['tv', 'TV'], ['rear_spoiler', 'Rear Spoiler'], ['wheel_spanner', 'Wheel Spanner'],
                        ['keyless_entry', 'Keyless Entry'], ['alloy_wheels', 'Alloy Wheels'], ['abs', 'ABS']],
                    [['sunroof', 'Sunroof'], ['power_window', 'Power Window'], ['radio', 'AM/FM Radio'],
                        ['power_seat', 'Power Seat'], ['central_locking', 'Central Locking'], ['fog_lights', 'Fog Lights'],
                        ['one_owner', 'One Owner'], ['power_mirror', 'Power Mirror'], ['side_skirts', 'Side Skirts']],
                    [['leather_seat', 'Leather Seat'], ['air_conditioning', 'A/C'], ['cd_changer', 'CD Changer'],
                        ['back_tire', 'Back Tire'], ['jack', 'Jack'], ['back_camera', 'Back Camera'],
                        ['navigation', 'Navigation'], ['spare_tire', 'Spare Tire'], ['push_start', 'Push Start']],
                    [['front_lip_spoiler', 'Front Lip Spoiler'], ['non_smoker', 'Non-Smoker'], ['side_airbag', 'Side Airbag'],
                        ['body_kit', 'Body Kit'], ['dvd', 'DVD'], ['grill_guard', 'Grill Guard'],
                        ['turbo', 'Turbo'], ['4WD', '4WD'], ['2WD', '2WD']],
                ];
            @endphp

            <ul class="bwd-feats-list">
                @foreach ($optionGroups as $group)
                    @foreach ($group as $option)
                        @php $on = in_array($option[0], $features); @endphp
                        <li class="bwd-feat {{ $on ? 'is-on' : 'is-off' }}">
                            <i class="fa {{ $on ? 'fa-check-circle' : 'fa-times-circle' }}" aria-hidden="true"></i>
                            {{ $option[1] }}
                        </li>
                    @endforeach
                @endforeach
            </ul>
        </section>

        @include('site.partials._import-cost-estimate')

        @include('site.partials._vehicle-ai-assistant')

        @include('site.partials.lead')

        <p class="bwd-note">
            * Registration year/month is the registration date in the stock country.
            * Manufacture year/month is supplied by the database provider and {{ config('app.name') }} is not
            responsible for loss or damage caused by this information.<br>
            Check the import regulations of your own country for this vehicle. Actual weight may differ.
        </p>

        <div class="row mb-30">
            <div class="col-md-4">
                <div class="how-get-profoma">
                    <div class="heading-profoma-red">How to get a proforma invoice</div>
                    <div class="heading-profoma">To get a proforma invoice, please do the following:</div>
                </div>
            </div>
            <div class="col-md-8 profoma-steps">
                <div class="col-md-3">
                    <div class="heading-step">Step 01</div>
                    <p>Fill out the enquiry fields below and submit the form.</p>
                </div>
                <div class="col-md-3">
                    <div class="heading-step">Step 02</div>
                    <p>You will receive a quotation from {{ config('app.name') }} by email.</p>
                </div>
                <div class="col-md-3">
                    <div class="heading-step">Step 03</div>
                    <p>Reply to the email if you accept the quotation.</p>
                </div>
                <div class="col-md-3">
                    <div class="heading-step">Step 04</div>
                    <p>We issue the Proforma Invoice once the steps above are complete.</p>
                </div>
            </div>
        </div>
    </div>

    <section class="bwd-makes">
        <div class="container">
            <h2 class="bwd-makes-title">Browse cars by make</h2>
            <ul class="bwd-makes-list">
                @foreach (footerMakesList() as $make)
                    <li>
                        <a href="{{ url('listings?make=' . $make->id) }}">
                            <img class="bwd-makes-logo" src="{{ asset('uploads/make/images/' . $make->logo) }}"
                                alt="" loading="lazy" />
                            <span class="bwd-makes-name">{{ strtoupper($make->name) }}</span>
                            <span class="bwd-makes-count">{{ number_format($make->stocks_count) }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endsection

@push('page-scripts')
    <script>
        (function () {
            var stage = document.getElementById('bwdStage');
            if (!stage) {
                return;
            }

            var thumbs = [].slice.call(document.querySelectorAll('.bwd-thumb'));
            var indexOut = document.getElementById('bwdIndex');
            var current = 0;

            function show(i) {
                if (!thumbs.length) {
                    return;
                }
                current = (i + thumbs.length) % thumbs.length;
                stage.src = thumbs[current].querySelector('img').src;
                thumbs.forEach(function (t, n) {
                    t.classList.toggle('is-active', n === current);
                    t.setAttribute('aria-selected', n === current ? 'true' : 'false');
                });
                if (indexOut) {
                    indexOut.textContent = current + 1;
                }
            }

            thumbs.forEach(function (t) {
                t.addEventListener('click', function () {
                    show(parseInt(t.getAttribute('data-index'), 10));
                });
            });

            ['prev', 'next'].forEach(function (dir) {
                var btn = document.querySelector('.bwd-arrow-' + dir);
                if (btn) {
                    btn.addEventListener('click', function () {
                        show(current + (dir === 'next' ? 1 : -1));
                    });
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.target && /^(INPUT|TEXTAREA|SELECT)$/.test(e.target.tagName)) {
                    return;
                }
                if (e.key === 'ArrowLeft') { show(current - 1); }
                if (e.key === 'ArrowRight') { show(current + 1); }
            });
        })();

        function landOnDetails() {
            var element = document.querySelector("#vechile-detail-page");
            if (!element) {
                return;
            }
            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            element.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
        }

        if (document.readyState === 'complete') {
            requestAnimationFrame(landOnDetails);
        } else {
            window.addEventListener('load', function () {
                requestAnimationFrame(landOnDetails);
            }, { once: true });
        }
    </script>
@endpush
