@extends('layouts.web.app')

@section('OptionalCSS')
    <style>
        .bwa-page {
            --bw-steel: #5f7183;
            margin-top: 28px;
            padding: 42px 0 72px;
            border-radius: 24px 24px 0 0;
            background: var(--bw-bg);
            color: var(--bw-text);
            font-family: 'Barlow', 'Open Sans', sans-serif;
        }

        .site_wrapper:has(> .bwa-page) .home-form.bw-search-panel {
            box-shadow: 0 14px 32px rgba(7, 27, 43, .22);
        }

        .bwa-container {
            width: 1170px;
            max-width: 100%;
            margin: 0 auto;
            padding: 0 15px;
        }

        .bwa-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 24px;
            color: var(--bw-steel);
            font-size: 13px;
        }

        .bwa-breadcrumb a {
            color: var(--bw-text);
        }

        .bwa-breadcrumb a:hover,
        .bwa-breadcrumb a:focus-visible {
            color: var(--bw-red);
        }

        .bwa-breadcrumb span {
            color: var(--bw-ink);
            font-weight: 600;
        }

        .bwa-breadcrumb i {
            color: #a9b7c5;
            font-size: 11px;
        }

        .bwa-hero {
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr);
            gap: 34px;
            align-items: stretch;
        }

        .bwa-hero-copy {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 12px 0;
        }

        .bwa-eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 10px;
            color: var(--bw-red-dark);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        .bwa-hero h1 {
            max-width: 620px;
            margin: 0;
            color: var(--bw-ink);
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 54px;
            font-weight: 800;
            line-height: .98;
            letter-spacing: .4px;
            text-transform: uppercase;
            text-wrap: balance;
        }

        .bwa-hero h1 span {
            color: var(--bw-red);
        }

        .bwa-hero-lead {
            max-width: 590px;
            margin: 18px 0 23px;
            color: var(--bw-text);
            font-size: 16px;
            line-height: 1.7;
        }

        .bwa-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .bwa-btn {
            display: inline-flex;
            min-height: 47px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 21px;
            border: 1px solid transparent;
            border-radius: 9px;
            background: linear-gradient(135deg, var(--bw-red-dark) 0%, #9f0c24 100%);
            box-shadow: 0 9px 20px rgba(200, 16, 46, .22);
            color: #fff;
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: .9px;
            text-transform: uppercase;
            transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
        }

        .bwa-btn:hover,
        .bwa-btn:focus-visible {
            transform: translateY(-2px);
            filter: brightness(1.06);
            box-shadow: 0 12px 24px rgba(200, 16, 46, .3);
            color: #fff;
            text-decoration: none;
        }

        .bwa-btn--ghost {
            border-color: var(--bw-line);
            background: var(--bw-surface);
            box-shadow: var(--bw-shadow-card);
            color: var(--bw-ink);
        }

        .bwa-btn--ghost:hover,
        .bwa-btn--ghost:focus-visible {
            border-color: rgba(227, 30, 37, .3);
            box-shadow: var(--bw-shadow-lift);
            color: var(--bw-ink);
        }

        .bwa-hero-visual {
            position: relative;
            min-height: 350px;
            overflow: hidden;
            border-radius: 18px;
            background: var(--bw-navy);
            box-shadow: var(--bw-shadow-lift);
            isolation: isolate;
        }

        .bwa-hero-visual img {
            position: absolute;
            inset: 0;
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .bwa-hero-visual::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1;
            background: linear-gradient(180deg, rgba(7, 27, 43, .05) 0%, rgba(7, 27, 43, .78) 100%);
        }

        .bwa-visual-note {
            position: absolute;
            right: 20px;
            bottom: 20px;
            left: 20px;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 17px;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 12px;
            background: rgba(7, 27, 43, .72);
            color: #fff;
            backdrop-filter: blur(5px);
        }

        .bwa-visual-note i {
            color: var(--bw-amber-soft);
            font-size: 22px;
        }

        .bwa-visual-note strong,
        .bwa-visual-note span {
            display: block;
        }

        .bwa-visual-note strong {
            margin-bottom: 3px;
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 19px;
            letter-spacing: .6px;
            text-transform: uppercase;
        }

        .bwa-visual-note span {
            color: #d2deea;
            font-size: 12.5px;
        }

        .bwa-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            margin: 26px 0 0;
            overflow: hidden;
            border: 1px solid var(--bw-line);
            border-radius: 15px;
            background: var(--bw-surface);
            box-shadow: var(--bw-shadow-card);
        }

        .bwa-stats > div {
            padding: 21px 24px;
            text-align: center;
        }

        .bwa-stats > div + div {
            border-left: 1px solid var(--bw-line);
        }

        .bwa-stats dt {
            color: var(--bw-ink);
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 35px;
            font-weight: 800;
            line-height: 1;
        }

        .bwa-stats dd {
            margin: 6px 0 0;
            color: var(--bw-steel);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
        }

        .bwa-section {
            padding-top: 58px;
        }

        .bwa-section-head {
            margin-bottom: 24px;
        }

        .bwa-section-head--center {
            max-width: 680px;
            margin-right: auto;
            margin-left: auto;
            text-align: center;
        }

        .bwa-section-head--center .bwa-eyebrow {
            justify-content: center;
        }

        .bwa-section-head h2 {
            margin: 0;
            color: var(--bw-ink);
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 36px;
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: .5px;
            text-transform: uppercase;
            text-wrap: balance;
        }

        .bwa-section-head p:last-child {
            max-width: 650px;
            margin: 11px 0 0;
            color: var(--bw-text);
            font-size: 14.5px;
            line-height: 1.65;
        }

        .bwa-section-head--center p:last-child {
            margin-right: auto;
            margin-left: auto;
        }

        .bwa-story {
            display: grid;
            grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr);
            gap: 42px;
            align-items: start;
        }

        .bwa-story-copy p {
            margin: 0 0 15px;
            color: var(--bw-text);
            font-size: 15px;
            line-height: 1.75;
        }

        .bwa-story-copy p:last-child {
            margin-bottom: 0;
        }

        .bwa-story-copy .bwa-lead {
            color: var(--bw-ink);
            font-size: 17px;
            font-weight: 600;
        }

        .bwa-timeline {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin: 28px 0 0;
            padding: 0;
            list-style: none;
        }

        .bwa-timeline li {
            position: relative;
            padding: 22px;
            overflow: hidden;
            border: 1px solid var(--bw-line);
            border-radius: 14px;
            background: var(--bw-surface);
            box-shadow: var(--bw-shadow-card);
        }

        .bwa-step {
            display: inline-grid;
            width: 36px;
            height: 36px;
            margin-bottom: 14px;
            place-items: center;
            border-radius: 9px;
            background: #fff1f2;
            color: var(--bw-red);
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 16px;
            font-weight: 800;
        }

        .bwa-timeline h3 {
            margin: 0 0 7px;
            color: var(--bw-ink);
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: .4px;
            text-transform: uppercase;
        }

        .bwa-timeline p {
            margin: 0;
            color: var(--bw-text);
            font-size: 13.5px;
            line-height: 1.65;
        }

        .bwa-feature-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
        }

        .bwa-feature {
            padding: 23px;
            border: 1px solid var(--bw-line);
            border-radius: 14px;
            background: var(--bw-surface);
            box-shadow: var(--bw-shadow-card);
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
        }

        .bwa-feature:hover {
            transform: translateY(-4px);
            border-color: rgba(227, 30, 37, .28);
            box-shadow: var(--bw-shadow-lift);
        }

        .bwa-feature-icon {
            display: grid;
            width: 43px;
            height: 43px;
            margin-bottom: 15px;
            place-items: center;
            border-radius: 11px;
            background: var(--bw-navy-gradient);
            color: var(--bw-amber-soft);
            font-size: 18px;
        }

        .bwa-feature h3 {
            margin: 0 0 8px;
            color: var(--bw-ink);
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: .4px;
            text-transform: uppercase;
        }

        .bwa-feature p {
            margin: 0;
            color: var(--bw-text);
            font-size: 13.5px;
            line-height: 1.65;
        }

        .bwa-vision {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 42px;
            align-items: center;
            margin-top: 58px;
            padding: 38px;
            border-top: 4px solid var(--bw-red);
            border-radius: 17px;
            background: var(--bw-navy-gradient);
            box-shadow: 0 18px 38px rgba(7, 27, 43, .22);
            color: #dbe6f2;
        }

        .bwa-vision .bwa-eyebrow {
            color: var(--bw-amber-soft);
        }

        .bwa-vision h2 {
            margin: 0;
            color: #fff;
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 37px;
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .bwa-vision-copy > p:last-child {
            margin: 0 0 18px;
            color: #c3d2e0;
            font-size: 14.5px;
            line-height: 1.75;
        }

        .bwa-principles {
            display: grid;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .bwa-principles li {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 13px;
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 9px;
            background: rgba(255, 255, 255, .06);
            color: #fff;
            font-size: 13.5px;
            font-weight: 600;
        }

        .bwa-principles i {
            color: var(--bw-amber-soft);
        }

        .bwa-region-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .bwa-region {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 20px;
            border: 1px solid var(--bw-line);
            border-radius: 13px;
            background: var(--bw-surface);
            box-shadow: var(--bw-shadow-card);
        }

        .bwa-region-icon {
            display: grid;
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            place-items: center;
            border-radius: 9px;
            background: #eef3f9;
            color: var(--bw-navy-700);
        }

        .bwa-region h3 {
            margin: 1px 0 6px;
            color: var(--bw-ink);
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: .4px;
            text-transform: uppercase;
        }

        .bwa-region p {
            margin: 0;
            color: var(--bw-text);
            font-size: 12.5px;
            line-height: 1.65;
        }

        .bwa-cta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            margin-top: 58px;
            padding: 32px 36px;
            border-radius: 16px;
            background: var(--bw-navy-gradient);
            box-shadow: 0 16px 34px rgba(7, 27, 43, .22);
            color: #dbe6f2;
        }

        .bwa-cta .bwa-eyebrow {
            color: var(--bw-amber-soft);
        }

        .bwa-cta h2 {
            margin: 0 0 8px;
            color: #fff;
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 31px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .bwa-cta p:last-child {
            max-width: 650px;
            margin: 0;
            color: #c3d2e0;
            font-size: 14px;
            line-height: 1.65;
        }

        .bwa-cta-actions {
            display: flex;
            flex: 0 0 auto;
            flex-wrap: wrap;
            gap: 10px;
        }

        .bwa-cta .bwa-btn--ghost {
            border-color: rgba(255, 255, 255, .28);
            background: rgba(255, 255, 255, .07);
            color: #fff;
        }

        .bwa-cta .bwa-btn--ghost:hover,
        .bwa-cta .bwa-btn--ghost:focus-visible {
            border-color: rgba(255, 194, 51, .55);
            background: rgba(255, 255, 255, .12);
            color: #fff;
        }

        .bwa-contact-strip {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 18px;
        }

        .bwa-contact-item {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            padding: 17px 18px;
            border: 1px solid var(--bw-line);
            border-radius: 12px;
            background: var(--bw-surface);
            box-shadow: var(--bw-shadow-card);
            color: var(--bw-ink);
        }

        a.bwa-contact-item:hover,
        a.bwa-contact-item:focus-visible {
            border-color: rgba(227, 30, 37, .3);
            color: var(--bw-ink);
            text-decoration: none;
        }

        .bwa-contact-icon {
            display: grid;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            place-items: center;
            border-radius: 10px;
            background: #fff1f2;
            color: var(--bw-red);
        }

        .bwa-contact-copy {
            min-width: 0;
        }

        .bwa-contact-copy small,
        .bwa-contact-copy strong {
            display: block;
        }

        .bwa-contact-copy small {
            margin-bottom: 4px;
            color: var(--bw-steel);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .bwa-contact-copy strong,
        .bwa-contact-copy address {
            color: var(--bw-ink);
            font-size: 13px;
            font-style: normal;
            font-weight: 600;
            line-height: 1.5;
        }

        @media (max-width: 960px) {
            .bwa-hero {
                grid-template-columns: minmax(0, 1fr);
            }

            .bwa-hero-copy {
                padding-bottom: 0;
            }

            .bwa-hero-visual {
                min-height: 310px;
            }

            .bwa-story {
                grid-template-columns: minmax(0, 1fr);
                gap: 22px;
            }

            .bwa-feature-grid,
            .bwa-region-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .bwa-vision {
                grid-template-columns: minmax(0, 1fr);
                gap: 24px;
            }

            .bwa-cta {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 700px) {
            .bwa-page {
                padding-top: 30px;
                padding-bottom: 50px;
            }

            .bwa-hero h1 {
                font-size: 42px;
            }

            .bwa-timeline {
                grid-template-columns: minmax(0, 1fr);
            }

            .bwa-section,
            .bwa-vision,
            .bwa-cta {
                margin-top: 42px;
            }

            .bwa-section {
                padding-top: 0;
            }

            .bwa-section-head h2 {
                font-size: 30px;
            }

            .bwa-vision {
                padding: 28px 23px;
            }

            .bwa-vision h2 {
                font-size: 31px;
            }

            .bwa-cta {
                padding: 28px 23px;
            }

            .bwa-contact-strip {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 540px) {
            .bwa-hero h1 {
                font-size: 37px;
            }

            .bwa-hero-visual {
                min-height: 260px;
            }

            .bwa-stats > div {
                padding: 18px 8px;
            }

            .bwa-stats dt {
                font-size: 30px;
            }

            .bwa-stats dd {
                font-size: 9.5px;
                letter-spacing: .7px;
            }

            .bwa-feature-grid,
            .bwa-region-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .bwa-actions,
            .bwa-cta-actions {
                width: 100%;
            }

            .bwa-actions .bwa-btn,
            .bwa-cta-actions .bwa-btn {
                flex: 1 1 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .bwa-page *,
            .bwa-page *::before,
            .bwa-page *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
@endsection

@section('content')
    <main id="about-page" class="bwa-page">
        <div class="bwa-container">
            <nav class="bwa-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <i class="fa fa-angle-right" aria-hidden="true"></i>
                <span aria-current="page">About us</span>
            </nav>

            <section class="bwa-hero" aria-labelledby="about-title">
                <div class="bwa-hero-copy">
                    <p class="bwa-eyebrow"><i class="fa fa-building-o" aria-hidden="true"></i> About Bwagen</p>
                    <h1 id="about-title">Global cars.<br><span>Personal service.</span></h1>
                    <p class="bwa-hero-lead">We connect customers with quality vehicles from trusted markets around the world, making every step from selection to delivery simpler, clearer and more personal.</p>
                    <div class="bwa-actions">
                        <a class="bwa-btn" href="{{ url('/listings') }}"><i class="fa fa-car" aria-hidden="true"></i> Browse vehicles</a>
                        <a class="bwa-btn bwa-btn--ghost" href="{{ url('/contact-us') }}"><i class="fa fa-envelope-o" aria-hidden="true"></i> Talk to our team</a>
                    </div>
                </div>
                <div class="bwa-hero-visual">
                    <img src="{{ asset('web/img/banner-horizontal.jpg') }}" alt="Premium vehicles lined up in a showroom">
                    <div class="bwa-visual-note">
                        <i class="fa fa-heart-o" aria-hidden="true"></i>
                        <div>
                            <strong>Customer first. Always.</strong>
                            <span>Guidance you can trust, from the first question to final delivery.</span>
                        </div>
                    </div>
                </div>
            </section>

            <dl class="bwa-stats" aria-label="Bwagen at a glance">
                <div>
                    <dt>5</dt>
                    <dd>Continents served</dd>
                </div>
                <div>
                    <dt>107</dt>
                    <dd>Countries reached</dd>
                </div>
                <div>
                    <dt>6</dt>
                    <dd>Languages spoken</dd>
                </div>
            </dl>

            <section class="bwa-section" aria-labelledby="story-title">
                <div class="bwa-story">
                    <div class="bwa-section-head">
                        <p class="bwa-eyebrow"><i class="fa fa-book" aria-hidden="true"></i> Our story</p>
                        <h2 id="story-title">From Tokyo to the world</h2>
                    </div>
                    <div class="bwa-story-copy">
                        <p class="bwa-lead">Welcome to Bwagen, your trusted partner in sourcing high-quality vehicles from around the world.</p>
                        <p>Bwagen began in Tokyo with a clear vision: make international vehicle trading more straightforward and customer-focused. Today, we source vehicles from Japan, Germany, Thailand and the UK, connecting reliable stock with buyers across the globe.</p>
                        <p>Our team combines market knowledge, careful vehicle selection and practical import guidance so customers can choose with confidence, wherever they are located.</p>
                    </div>
                </div>

                <ol class="bwa-timeline">
                    <li>
                        <span class="bwa-step">01</span>
                        <h3>Tokyo roots</h3>
                        <p>Our journey started with a commitment to excellence, integrity and a better vehicle-buying experience.</p>
                    </li>
                    <li>
                        <span class="bwa-step">02</span>
                        <h3>Global sourcing</h3>
                        <p>Trusted supply networks across four major automotive markets give our customers a wider, more relevant selection.</p>
                    </li>
                    <li>
                        <span class="bwa-step">03</span>
                        <h3>Customer-first service</h3>
                        <p>Personal guidance and clear communication continue to shape every recommendation and every delivery.</p>
                    </li>
                </ol>
            </section>

            <section class="bwa-section" aria-labelledby="values-title">
                <div class="bwa-section-head bwa-section-head--center">
                    <p class="bwa-eyebrow"><i class="fa fa-diamond" aria-hidden="true"></i> Why Bwagen</p>
                    <h2 id="values-title">Simple, fast and reliable</h2>
                    <p>We bring the right people, vehicles and processes together so importing your next car feels manageable from day one.</p>
                </div>

                <div class="bwa-feature-grid">
                    <article class="bwa-feature">
                        <span class="bwa-feature-icon"><i class="fa fa-check-square-o" aria-hidden="true"></i></span>
                        <h3>Simple process</h3>
                        <p>Clear vehicle details, transparent pricing and step-by-step guidance keep the purchase and import process easy to follow.</p>
                    </article>
                    <article class="bwa-feature">
                        <span class="bwa-feature-icon"><i class="fa fa-ship" aria-hidden="true"></i></span>
                        <h3>Fast delivery</h3>
                        <p>An efficient logistics network and experienced shipping partners help move your vehicle quickly and reliably.</p>
                    </article>
                    <article class="bwa-feature">
                        <span class="bwa-feature-icon"><i class="fa fa-shield" aria-hidden="true"></i></span>
                        <h3>Quality assurance</h3>
                        <p>Vehicles are sourced from trusted auction houses, dealerships and sellers, with careful attention to condition and quality.</p>
                    </article>
                    <article class="bwa-feature">
                        <span class="bwa-feature-icon"><i class="fa fa-tags" aria-hidden="true"></i></span>
                        <h3>Transparent pricing</h3>
                        <p>Honest, competitive pricing gives you a clearer view of your options and helps you plan your purchase with confidence.</p>
                    </article>
                    <article class="bwa-feature">
                        <span class="bwa-feature-icon"><i class="fa fa-globe" aria-hidden="true"></i></span>
                        <h3>Global reach</h3>
                        <p>Our international team supports customers across Asia, Europe, Africa, the Caribbean, Australasia and beyond.</p>
                    </article>
                    <article class="bwa-feature">
                        <span class="bwa-feature-icon"><i class="fa fa-users" aria-hidden="true"></i></span>
                        <h3>Customer-first support</h3>
                        <p>From choosing a vehicle to understanding delivery and after-sales needs, our team is ready to help at every stage.</p>
                    </article>
                </div>
            </section>

            <section class="bwa-vision" aria-labelledby="vision-title">
                <div>
                    <p class="bwa-eyebrow"><i class="fa fa-eye" aria-hidden="true"></i> Our vision</p>
                    <h2 id="vision-title">Quality vehicles, within reach for everyone.</h2>
                </div>
                <div class="bwa-vision-copy">
                    <p>We envision a world where owning a quality vehicle is within reach, regardless of location. Through innovation, integrity and exceptional service, Bwagen continues to build a more connected global automotive marketplace.</p>
                    <ul class="bwa-principles">
                        <li><i class="fa fa-check-circle" aria-hidden="true"></i> Innovation that makes buying simpler</li>
                        <li><i class="fa fa-check-circle" aria-hidden="true"></i> Integrity in every recommendation</li>
                        <li><i class="fa fa-check-circle" aria-hidden="true"></i> Service that puts customers first</li>
                    </ul>
                </div>
            </section>

            <section class="bwa-section" aria-labelledby="reach-title">
                <div class="bwa-section-head bwa-section-head--center">
                    <p class="bwa-eyebrow"><i class="fa fa-map-o" aria-hidden="true"></i> Global reach</p>
                    <h2 id="reach-title">Local understanding. International experience.</h2>
                    <p>Our multilingual team works with customers across diverse markets, combining global reach with personal service.</p>
                </div>

                <div class="bwa-region-grid">
                    <article class="bwa-region">
                        <span class="bwa-region-icon"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
                        <div>
                            <h3>Asia</h3>
                            <p>Malaysia, Singapore, Sri Lanka, Bangladesh, India, Hong Kong and Pakistan.</p>
                        </div>
                    </article>
                    <article class="bwa-region">
                        <span class="bwa-region-icon"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
                        <div>
                            <h3>Europe</h3>
                            <p>United Kingdom, Ireland, Cyprus and Malta.</p>
                        </div>
                    </article>
                    <article class="bwa-region">
                        <span class="bwa-region-icon"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
                        <div>
                            <h3>Africa</h3>
                            <p>Kenya, Tanzania, Zambia, Botswana, Zimbabwe, Mauritius, South Africa, Ghana and Nigeria.</p>
                        </div>
                    </article>
                    <article class="bwa-region">
                        <span class="bwa-region-icon"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
                        <div>
                            <h3>Caribbean</h3>
                            <p>Jamaica, Trinidad and Tobago, Barbados and The Bahamas.</p>
                        </div>
                    </article>
                    <article class="bwa-region">
                        <span class="bwa-region-icon"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
                        <div>
                            <h3>Australasia</h3>
                            <p>Australia, New Zealand, Papua New Guinea and Fiji.</p>
                        </div>
                    </article>
                    <article class="bwa-region">
                        <span class="bwa-region-icon"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
                        <div>
                            <h3>South America</h3>
                            <p>Guyana and Suriname, supported by our international customer service team.</p>
                        </div>
                    </article>
                </div>
            </section>

            <section class="bwa-cta" aria-labelledby="about-cta-title">
                <div>
                    <p class="bwa-eyebrow"><i class="fa fa-key" aria-hidden="true"></i> Your next car starts here</p>
                    <h2 id="about-cta-title">Ready to find the right vehicle?</h2>
                    <p>Explore our current inventory or tell us what you are looking for. Our team will help you take the next step with confidence.</p>
                    <p class="bwa-cta-note"><i class="fa fa-magic" aria-hidden="true"></i> <strong>NEW:</strong> Try our AI-powered import cost estimator — get instant landed cost breakdowns and vehicle recommendations tailored to your budget and destination.</p>
                </div>
                <div class="bwa-cta-actions">
                    <a class="bwa-btn" href="{{ url('/listings') }}"><i class="fa fa-search" aria-hidden="true"></i> View all cars</a>
                    <a class="bwa-btn bwa-btn--ghost" href="{{ url('/contact-us') }}"><i class="fa fa-envelope-o" aria-hidden="true"></i> Contact us</a>
                </div>
            </section>

            <section class="bwa-contact-strip" aria-label="Contact Bwagen">
                <a class="bwa-contact-item" href="tel:+923408376090">
                    <span class="bwa-contact-icon"><i class="fa fa-phone" aria-hidden="true"></i></span>
                    <span class="bwa-contact-copy">
                        <small>Call our team</small>
                        <strong>+92 3408-376090</strong>
                    </span>
                </a>
                <a class="bwa-contact-item" href="mailto:ask@bwagen.com">
                    <span class="bwa-contact-icon"><i class="fa fa-envelope-o" aria-hidden="true"></i></span>
                    <span class="bwa-contact-copy">
                        <small>Email us</small>
                        <strong>ask@bwagen.com</strong>
                    </span>
                </a>
                <div class="bwa-contact-item">
                    <span class="bwa-contact-icon"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
                    <div class="bwa-contact-copy">
                        <small>Japan office</small>
                        <address>Gifu-Ken Nakatsugawa Shi<br>Naegi 4933-3, Japan 508-0101</address>
                    </div>
                </div>
            </section>
        </div>
    </main>
@endsection
