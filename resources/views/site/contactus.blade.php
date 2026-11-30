@extends('layouts.web.app')

@section('OptionalCSS')
    <style>
        .bwc-page {
            --bw-steel: #5f7183;
            margin-top: 28px;
            padding: 42px 0 72px;
            border-radius: 24px 24px 0 0;
            background: var(--bw-bg);
            color: var(--bw-text);
            font-family: 'Barlow', 'Open Sans', sans-serif;
        }

        .site_wrapper:has(> .bwc-page) .home-form.bw-search-panel {
            box-shadow: 0 14px 32px rgba(7, 27, 43, .22);
        }

        .bwc-container {
            width: 1170px;
            max-width: 100%;
            margin: 0 auto;
            padding: 0 15px;
        }

        .bwc-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 24px;
            color: var(--bw-steel);
            font-size: 13px;
        }

        .bwc-breadcrumb a {
            color: var(--bw-text);
        }

        .bwc-breadcrumb a:hover,
        .bwc-breadcrumb a:focus-visible {
            color: var(--bw-red);
        }

        .bwc-breadcrumb span {
            color: var(--bw-ink);
            font-weight: 600;
        }

        .bwc-breadcrumb i {
            color: #a9b7c5;
            font-size: 11px;
        }

        .bwc-intro {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 30px;
            margin-bottom: 28px;
        }

        .bwc-eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 9px;
            color: var(--bw-red-dark);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        .bwc-intro h1 {
            margin: 0;
            color: var(--bw-ink);
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 46px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .bwc-intro h1 span {
            color: var(--bw-red);
        }

        .bwc-intro-copy > p:last-child {
            max-width: 650px;
            margin: 13px 0 0;
            color: var(--bw-text);
            font-size: 15.5px;
            line-height: 1.65;
        }

        .bwc-response {
            display: flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 11px;
            min-width: 245px;
            padding: 14px 17px;
            border: 1px solid var(--bw-line);
            border-radius: 13px;
            background: var(--bw-surface);
            box-shadow: var(--bw-shadow-card);
        }

        .bwc-response-dot {
            position: relative;
            width: 11px;
            height: 11px;
            flex: 0 0 11px;
            border-radius: 50%;
            background: var(--bw-success);
            box-shadow: 0 0 0 5px rgba(31, 157, 85, .12);
        }

        .bwc-response strong,
        .bwc-response span:last-child {
            display: block;
        }

        .bwc-response strong {
            margin-bottom: 3px;
            color: var(--bw-ink);
            font-size: 14px;
        }

        .bwc-response span:last-child {
            color: var(--bw-steel);
            font-size: 12.5px;
        }

        .bwc-channels {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 26px;
        }

        .bwc-channel {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
            padding: 17px 18px;
            border: 1px solid var(--bw-line);
            border-radius: 13px;
            background: var(--bw-surface);
            box-shadow: var(--bw-shadow-card);
            color: var(--bw-ink);
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
        }

        .bwc-channel:hover,
        .bwc-channel:focus-visible {
            transform: translateY(-3px);
            border-color: rgba(227, 30, 37, .32);
            box-shadow: var(--bw-shadow-lift);
            color: var(--bw-ink);
            text-decoration: none;
        }

        .bwc-channel-icon {
            display: grid;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            place-items: center;
            border-radius: 11px;
            background: #fff1f2;
            color: var(--bw-red);
            font-size: 18px;
        }

        .bwc-channel:nth-child(2) .bwc-channel-icon {
            background: #eaf8f0;
            color: #178347;
        }

        .bwc-channel-copy {
            min-width: 0;
        }

        .bwc-channel-copy span,
        .bwc-channel-copy strong {
            display: block;
        }

        .bwc-channel-copy span {
            margin-bottom: 3px;
            color: var(--bw-steel);
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .bwc-channel-copy strong {
            overflow: hidden;
            font-size: 15px;
            font-weight: 600;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .bwc-channel > i {
            margin-left: auto;
            color: var(--bw-steel);
            font-size: 13px;
        }

        .bwc-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(0, .85fr);
            gap: 24px;
            align-items: start;
        }

        .bwc-form-card {
            min-width: 0;
            padding: 28px;
            border: 1px solid var(--bw-line);
            border-radius: 16px;
            background: var(--bw-surface);
            box-shadow: var(--bw-shadow-card);
        }

        .bwc-card-heading {
            margin-bottom: 23px;
            padding-bottom: 17px;
            border-bottom: 1px solid var(--bw-line);
        }

        .bwc-card-heading h2 {
            margin: 0 0 6px;
            color: var(--bw-ink);
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .bwc-card-heading p {
            margin: 0;
            color: var(--bw-steel);
            font-size: 13.5px;
            line-height: 1.55;
        }

        .bwc-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px 16px;
        }

        .bwc-field {
            min-width: 0;
        }

        .bwc-field--full {
            grid-column: 1 / -1;
        }

        .bwc-field > label,
        .bwc-vehicle legend {
            display: block;
            margin: 0 0 7px;
            padding: 0;
            color: var(--bw-ink);
            font-size: 13px;
            font-weight: 700;
        }

        .bwc-required {
            margin-left: 3px;
            color: var(--bw-red);
        }

        .bwc-optional {
            margin-left: 4px;
            color: var(--bw-steel);
            font-size: 11.5px;
            font-weight: 500;
        }

        .bwc-page .form-control-KI {
            height: 48px;
            margin: 0;
            padding: 0 13px;
            border: 1px solid #c9d4e0;
            border-radius: 9px;
            background-color: #fff;
            color: var(--bw-ink);
            font-family: 'Barlow', 'Open Sans', sans-serif;
            font-size: 14.5px;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .bwc-page .form-control-KI::placeholder {
            color: #93a5b7;
        }

        .bwc-page .form-control-KI:focus {
            outline: none;
            border-color: var(--bw-red);
            box-shadow: 0 0 0 3px rgba(227, 30, 37, .14);
        }

        .bwc-field .select2-container {
            display: block;
            max-width: 100%;
        }

        .bwc-select2.select2-selection--single {
            height: 48px;
            border: 1px solid #c9d4e0;
            border-radius: 9px;
            background: #fff;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .bwc-field .select2-container--focus .bwc-select2,
        .bwc-field .select2-container--open .bwc-select2 {
            border-color: var(--bw-red);
            box-shadow: 0 0 0 3px rgba(227, 30, 37, .14);
        }

        .bwc-select2.select2-selection--single .select2-selection__rendered {
            padding-left: 13px;
            padding-right: 34px;
            color: var(--bw-ink);
            font-family: 'Barlow', 'Open Sans', sans-serif;
            font-size: 14.5px;
            line-height: 46px;
        }

        .bwc-select2.select2-selection--single .select2-selection__placeholder {
            color: #93a5b7;
        }

        .bwc-select2.select2-selection--single .select2-selection__arrow {
            top: 1px;
            right: 2px;
            width: 32px;
            height: 46px;
        }

        .bwc-select2-drop.select2-dropdown {
            border: 1px solid #c9d4e0;
            border-radius: 10px;
            overflow: hidden;
            font-family: 'Barlow', 'Open Sans', sans-serif;
            box-shadow: 0 18px 40px rgba(7, 27, 43, .18);
        }

        .bwc-select2-drop.select2-dropdown .select2-results__option {
            padding: 9px 13px;
            color: var(--bw-text);
            font-size: 14px;
        }

        .bwc-select2-drop.select2-dropdown .select2-results__option[aria-selected="true"] {
            background: #eef3f9;
            color: var(--bw-navy-700);
            font-weight: 600;
        }

        .bwc-select2-drop.select2-dropdown .select2-results__option--highlighted,
        .bwc-select2-drop.select2-dropdown .select2-results__option--highlighted[aria-selected="true"] {
            background: var(--bw-navy-700);
            color: #fff;
        }

        .bwc-select2-drop.select2-dropdown .select2-search--dropdown {
            padding: 9px 10px;
            border-bottom: 1px solid var(--bw-line);
        }

        .bwc-select2-drop.select2-dropdown .select2-search__field {
            width: 100%;
            height: 36px;
            padding: 0 11px;
            border: 1px solid #c9d4e0;
            border-radius: 8px;
            color: var(--bw-ink);
            font-family: 'Barlow', 'Open Sans', sans-serif;
            font-size: 14px;
        }

        .bwc-select2-drop.select2-dropdown .select2-search__field:focus {
            outline: none;
            border-color: var(--bw-red);
            box-shadow: 0 0 0 3px rgba(227, 30, 37, .14);
        }

        .bwc-page textarea.form-control-KI {
            height: auto;
            min-height: 138px;
            padding-top: 12px;
            padding-bottom: 12px;
            line-height: 1.55;
            resize: vertical;
        }

        .bwc-phone .iti {
            width: 100%;
        }

        .bwc-phone #phone {
            padding-left: 82px;
        }

        .bwc-vehicle {
            min-width: 0;
            margin: 23px 0 0;
            padding: 19px 0 0;
            border: 0;
            border-top: 1px solid var(--bw-line);
        }

        .bwc-vehicle legend {
            float: left;
            width: 100%;
            margin-bottom: 5px;
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 18px;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .bwc-vehicle-note {
            clear: both;
            margin: 0 0 15px;
            color: var(--bw-steel);
            font-size: 12.5px;
            line-height: 1.5;
        }

        .bwc-vehicle + .bwc-form-grid {
            margin-top: 17px;
        }

        .bwc-page .bwc-error,
        .bwc-page label.error,
        .bwc-page span.error {
            display: block;
            margin-top: 6px;
            color: var(--bw-red-dark);
            font-size: 12px;
            font-weight: 600;
            line-height: 1.4;
        }

        .bwc-page .bwc-error:empty,
        .bwc-page label.error:empty,
        .bwc-page span.error:empty {
            display: none;
        }

        .bwc-page [aria-invalid="true"] {
            border-color: var(--bw-red) !important;
            box-shadow: 0 0 0 3px rgba(227, 30, 37, .1) !important;
        }

        .bwc-captcha {
            max-width: 100%;
            margin-top: 21px;
            overflow-x: auto;
            padding: 3px;
        }

        .bwc-form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-top: 22px;
            padding-top: 20px;
            border-top: 1px solid var(--bw-line);
        }

        .bwc-privacy {
            max-width: 330px;
            margin: 0;
            color: var(--bw-steel);
            font-size: 12px;
            line-height: 1.55;
        }

        .bwc-privacy a {
            color: var(--bw-text);
            font-weight: 600;
            text-decoration: underline;
        }

        .bwc-submit {
            display: inline-flex;
            min-width: 178px;
            height: 49px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin: 0;
            border-radius: 9px;
            background: var(--bw-red-gradient);
            box-shadow: 0 9px 20px rgba(200, 16, 46, .22);
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 17px;
            letter-spacing: 1px;
            transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
        }

        .bwc-submit:hover,
        .bwc-submit:focus-visible {
            transform: translateY(-2px);
            filter: brightness(1.06);
            box-shadow: 0 12px 24px rgba(200, 16, 46, .3);
            color: #fff;
        }

        .bwc-submit:disabled {
            transform: none;
            cursor: wait;
            filter: none;
            opacity: .68;
        }

        .bwc-form-status {
            margin: 14px 0 0;
            color: var(--bw-text);
            font-size: 13px;
            line-height: 1.5;
        }

        .bwc-form-status:empty {
            display: none;
        }

        .bwc-side {
            display: grid;
            gap: 18px;
        }

        .bwc-office,
        .bwc-expect {
            padding: 22px;
            border: 1px solid var(--bw-line);
            border-radius: 15px;
            background: var(--bw-surface);
            box-shadow: var(--bw-shadow-card);
        }

        .bwc-side-title {
            margin: 0 0 16px;
            color: var(--bw-ink);
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: .6px;
            text-transform: uppercase;
        }

        .bwc-side-title::after {
            content: "";
            display: block;
            width: 42px;
            height: 3px;
            margin-top: 7px;
            border-radius: 2px;
            background: var(--bw-red-gradient);
        }

        .bwc-office-row {
            display: flex;
            align-items: flex-start;
            gap: 11px;
        }

        .bwc-office-row + .bwc-office-row {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid var(--bw-line);
        }

        .bwc-office-row > i {
            width: 20px;
            margin-top: 2px;
            color: var(--bw-red);
            font-size: 16px;
            text-align: center;
        }

        .bwc-office-row strong,
        .bwc-office-row span {
            display: block;
        }

        .bwc-office-row strong {
            margin-bottom: 4px;
            color: var(--bw-ink);
            font-size: 13.5px;
        }

        .bwc-office-row span,
        .bwc-office-row a {
            color: var(--bw-text);
            font-size: 13px;
            line-height: 1.6;
        }

        .bwc-office-row a:hover {
            color: var(--bw-red);
        }

        .bwc-help {
            position: relative;
            overflow: hidden;
            padding: 24px;
            border-top: 3px solid var(--bw-red);
            border-radius: 15px;
            background: var(--bw-navy-gradient);
            box-shadow: 0 14px 30px rgba(7, 27, 43, .24);
            color: #dbe6f2;
        }

        .bwc-help::after {
            content: "";
            position: absolute;
            right: -80px;
            bottom: -100px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(227, 30, 37, .18);
            pointer-events: none;
        }

        .bwc-help > * {
            position: relative;
            z-index: 1;
        }

        .bwc-help-icon {
            display: grid;
            width: 44px;
            height: 44px;
            margin-bottom: 13px;
            place-items: center;
            border-radius: 11px;
            background: rgba(255, 194, 51, .14);
            color: var(--bw-amber-soft);
            font-size: 19px;
        }

        .bwc-help h3 {
            margin: 0 0 7px;
            color: #fff;
            font-family: 'Barlow Condensed', 'Open Sans', sans-serif;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .bwc-help p {
            margin: 0 0 17px;
            color: #c3d2e0;
            font-size: 13.5px;
            line-height: 1.6;
        }

        .bwc-help-links {
            display: grid;
            gap: 9px;
        }

        .bwc-help-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 11px 13px;
            border: 1px solid rgba(255, 255, 255, .17);
            border-radius: 9px;
            background: rgba(255, 255, 255, .06);
            color: #fff;
            font-size: 13.5px;
            font-weight: 600;
            transition: background .18s ease, border-color .18s ease;
        }

        .bwc-help-link:hover,
        .bwc-help-link:focus-visible {
            border-color: rgba(255, 194, 51, .5);
            background: rgba(255, 255, 255, .12);
            color: #fff;
            text-decoration: none;
        }

        .bwc-help-link i {
            color: var(--bw-amber-soft);
        }

        .bwc-expect-list {
            display: grid;
            gap: 12px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .bwc-expect-list li {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            color: var(--bw-text);
            font-size: 13px;
            line-height: 1.5;
        }

        .bwc-expect-list i {
            margin-top: 2px;
            color: var(--bw-success);
        }

        @media (max-width: 900px) {
            .bwc-intro {
                align-items: flex-start;
                flex-direction: column;
                gap: 18px;
            }

            .bwc-layout {
                grid-template-columns: minmax(0, 1fr);
            }

            .bwc-side {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .bwc-help {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 700px) {
            .bwc-page {
                padding-top: 30px;
                padding-bottom: 50px;
            }

            .bwc-intro h1 {
                font-size: 37px;
            }

            .bwc-channels {
                grid-template-columns: minmax(0, 1fr);
            }

            .bwc-form-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .bwc-field--full {
                grid-column: auto;
            }

            .bwc-form-footer {
                align-items: stretch;
                flex-direction: column;
            }

            .bwc-submit {
                width: 100%;
            }
        }

        @media (max-width: 540px) {
            .bwc-form-card {
                padding: 21px 17px;
            }

            .bwc-side {
                grid-template-columns: minmax(0, 1fr);
            }

            .bwc-help {
                grid-column: auto;
            }

            .bwc-response {
                width: 100%;
                min-width: 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .bwc-page *,
            .bwc-page *::before,
            .bwc-page *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
@endsection

@section('content')
    <main id="contact-page" class="bwc-page">
        <div class="bwc-container">
            <nav class="bwc-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <i class="fa fa-angle-right" aria-hidden="true"></i>
                <span aria-current="page">Contact us</span>
            </nav>

            <header class="bwc-intro">
                <div class="bwc-intro-copy">
                    <p class="bwc-eyebrow"><i class="fa fa-headphones" aria-hidden="true"></i> Support &amp; sales</p>
                    <h1>Questions? <span>Let’s talk.</span></h1>
                    <p>Whether you are comparing models, planning an import or need help with an order, the Bwagen team is ready to help you move forward with confidence.</p>
                </div>
                <div class="bwc-response">
                    <span class="bwc-response-dot" aria-hidden="true"></span>
                    <div>
                        <strong>Real people. Real answers.</strong>
                        <span>We usually reply within 24 hours.</span>
                    </div>
                </div>
            </header>

            <section class="bwc-channels" aria-label="Ways to contact Bwagen">
                <a class="bwc-channel" href="tel:+923408376090">
                    <span class="bwc-channel-icon"><i class="fa fa-phone" aria-hidden="true"></i></span>
                    <span class="bwc-channel-copy">
                        <span>Call our team</span>
                        <strong>+92 3408-376090</strong>
                    </span>
                    <i class="fa fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a class="bwc-channel" href="https://wa.me/923408376090" target="_blank" rel="noopener noreferrer">
                    <span class="bwc-channel-icon"><i class="fa fa-whatsapp" aria-hidden="true"></i></span>
                    <span class="bwc-channel-copy">
                        <span>Chat on WhatsApp</span>
                        <strong>Start a conversation<span class="sr-only"> (opens in a new tab)</span></strong>
                    </span>
                    <i class="fa fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a class="bwc-channel" href="mailto:ask@bwagen.com">
                    <span class="bwc-channel-icon"><i class="fa fa-envelope-o" aria-hidden="true"></i></span>
                    <span class="bwc-channel-copy">
                        <span>Email us</span>
                        <strong>ask@bwagen.com</strong>
                    </span>
                    <i class="fa fa-arrow-right" aria-hidden="true"></i>
                </a>
            </section>

            <div class="bwc-layout">
                <section class="bwc-form-card" aria-labelledby="contact-form-title">
                    <div class="bwc-card-heading">
                        <h2 id="contact-form-title">Send us a message</h2>
                        <p>Tell us what you need. Fields marked with <span class="bwc-required" aria-hidden="true">*</span> are required.</p>
                    </div>

                    <form id="requestForm" novalidate>
                        @csrf
                        <div class="bwc-form-grid">
                            <div class="bwc-field">
                                <label for="contact-name">Full name<span class="bwc-required" aria-hidden="true">*</span></label>
                                <input id="contact-name" name="name" type="text" autocomplete="name" maxlength="40" placeholder="Your full name" class="form-control-KI" required>
                            </div>

                            <div class="bwc-field">
                                <label for="contact-email">Email address<span class="bwc-required" aria-hidden="true">*</span></label>
                                <input id="contact-email" name="email" type="email" inputmode="email" autocomplete="email" maxlength="40" placeholder="you@example.com" class="form-control-KI" required>
                            </div>

                            <div class="bwc-field bwc-phone">
                                <label for="phone">Phone number<span class="bwc-required" aria-hidden="true">*</span></label>
                                <input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" maxlength="25" placeholder="Your contact number" class="form-control-KI" required>
                            </div>

                            <div class="bwc-field">
                                <label id="contact-package-label" for="contact-package">Package</label>
                                <select id="contact-package" name="package" class="form-control-KI">
                                    <option value="">Select a package</option>
                                    @foreach (packageList() as $package)
                                        <option value="{{ $package->name }}">{{ strtoupper($package->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <fieldset class="bwc-vehicle">
                            <legend>Vehicle interest <span class="bwc-optional">Optional</span></legend>
                            <p class="bwc-vehicle-note">Already found a car? Add its make and model so we can give you a more relevant answer.</p>
                            <div class="bwc-form-grid">
                                <div class="bwc-field">
                                    <label id="contact-make-label" for="contact-make">Make</label>
                                    <select id="contact-make" name="make" class="form-control-KI">
                                        <option value="">Select a make</option>
                                        @foreach (makesList() as $make)
                                            <option value="{{ $make->name }}">{{ strtoupper($make->name) . ' (' . number_format($make->stocks_count) . ')' }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="bwc-field">
                                    <label id="contact-model-label" for="contact-model">Model</label>
                                    <select id="contact-model" name="model" class="form-control-KI">
                                        <option value="">Select a model</option>
                                        @foreach (modelList() as $model)
                                            <option value="{{ $model->name }}">{{ strtoupper($model->name) . ' (' . number_format($model->stocks_count) . ')' }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </fieldset>

                        <div class="bwc-form-grid">
                            <div class="bwc-field bwc-field--full">
                                <label for="contact-message">How can we help?<span class="bwc-required" aria-hidden="true">*</span></label>
                                <textarea id="contact-message" name="message" rows="5" maxlength="500" placeholder="Share your question, the car you are interested in, or any details that will help us assist you." class="form-control-KI" required></textarea>
                            </div>
                        </div>

                        <div class="bwc-captcha">
                            {!! NoCaptcha::renderJs() !!}
                            {!! NoCaptcha::display() !!}
                        </div>

                        <div class="bwc-form-footer">
                            <p class="bwc-privacy">By sending this form, you agree that Bwagen may contact you about your enquiry. See our <a href="{{ url('/privacy_policy') }}">privacy policy</a>.</p>
                            <button class="KI-btn bwc-submit" type="submit">
                                <i class="fa fa-paper-plane" aria-hidden="true"></i>
                                <span>Send message</span>
                            </button>
                        </div>
                        <p class="bwc-form-status" id="contact-form-status" role="status" aria-live="polite"></p>
                    </form>
                </section>

                <aside class="bwc-side" aria-label="Contact information and helpful links">
                    <section class="bwc-office" aria-labelledby="contact-office-title">
                        <h3 class="bwc-side-title" id="contact-office-title">Our office</h3>
                        <div class="bwc-office-row">
                            <i class="fa fa-map-marker" aria-hidden="true"></i>
                            <div>
                                <strong>Bwagen Japan</strong>
                                <span>Gifu-Ken Nakatsugawa Shi<br>Naegi 4933-3, Japan 508-0101</span>
                            </div>
                        </div>
                        <div class="bwc-office-row">
                            <i class="fa fa-clock-o" aria-hidden="true"></i>
                            <div>
                                <strong>Response time</strong>
                                <span>Our team aims to reply to every enquiry within 24 hours.</span>
                            </div>
                        </div>
                    </section>

                    <section class="bwc-help" aria-labelledby="contact-help-title">
                        <span class="bwc-help-icon"><i class="fa fa-car" aria-hidden="true"></i></span>
                        <h3 id="contact-help-title">Still exploring?</h3>
                        <p>Browse available stock or learn how Bwagen makes importing your next vehicle simple.</p>
                        <div class="bwc-help-links">
                            <a class="bwc-help-link" href="{{ url('/listings') }}">Browse all cars <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                            <a class="bwc-help-link" href="{{ url('/how-to-buy') }}">How to buy <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                            <a class="bwc-help-link" href="{{ url('/faq') }}">Read FAQs <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </section>

                    <section class="bwc-expect" aria-labelledby="contact-expect-title">
                        <h3 class="bwc-side-title" id="contact-expect-title">What happens next</h3>
                        <ul class="bwc-expect-list">
                            <li><i class="fa fa-check-circle" aria-hidden="true"></i><span>A team member reviews your message and vehicle preferences.</span></li>
                            <li><i class="fa fa-check-circle" aria-hidden="true"></i><span>We contact you with relevant stock, pricing or next steps.</span></li>
                            <li><i class="fa fa-check-circle" aria-hidden="true"></i><span>You get clear guidance with no obligation to buy.</span></li>
                        </ul>
                    </section>
                </aside>
            </div>
        </div>
    </main>
@endsection

@push('page-scripts')
    <script>
        $(document).ready(function () {
            const form = document.getElementById('requestForm');
            const phoneInput = document.getElementById('phone');
            const submitButton = form.querySelector('button[type="submit"]');
            const statusMessage = document.getElementById('contact-form-status');
            const jq = window.BWJQ;

            if (jq && jq.fn && jq.fn.select2) {
                jq(form).find('select').each(function () {
                    const select = jq(this);
                    const optionCount = select.children('option').length;

                    if (select.hasClass('select2-hidden-accessible')) {
                        return;
                    }

                    select.select2({
                        width: '100%',
                        containerCssClass: 'bwc-select2',
                        dropdownCssClass: 'bwc-select2-drop',
                        minimumResultsForSearch: optionCount > 8 ? 8 : Infinity
                    });
                    const instance = select.data('select2');
                    const label = select[0].labels && select[0].labels[0];
                    const renderedId = instance.$selection.find('.select2-selection__rendered').attr('id');

                    if (label && label.id && renderedId) {
                        instance.$selection.attr('aria-labelledby', label.id + ' ' + renderedId);
                    }
                });
            }

            const iti = window.intlTelInput(phoneInput, {
                initialCountry: 'us',
                separateDialCode: true,
                utilsScript: "{{ asset('assets/plugins/intl-tel-input/js/utils.js') }}"
            });

            function resetCaptcha() {
                if (window.grecaptcha && typeof window.grecaptcha.reset === 'function') {
                    window.grecaptcha.reset();
                }
            }

            function firstErrorMessage(errors) {
                const firstKey = errors && Object.keys(errors)[0];
                return firstKey && errors[firstKey][0] ? errors[firstKey][0] : 'Please check your details and try again.';
            }

            function phoneDigits(value) {
                return value.replace(/\D/g, '');
            }

            $.validator.addMethod('validPhone', function (value) {
                const fullNumber = iti.getNumber() || value;
                return phoneDigits(fullNumber).length >= 6 && iti.isValidNumber();
            }, 'Please enter a valid phone number.');

            $('#requestForm').validate({
                rules: {
                    name: {
                        required: true,
                        maxlength: 40
                    },
                    email: {
                        required: true,
                        email: true,
                        maxlength: 40
                    },
                    phone: {
                        required: true,
                        validPhone: true
                    },
                    package: {
                        maxlength: 70
                    },
                    make: {
                        maxlength: 70
                    },
                    model: {
                        maxlength: 70
                    },
                    message: {
                        required: true,
                        maxlength: 500
                    }
                },
                messages: {
                    name: {
                        required: 'Please enter your name.',
                        maxlength: 'Name cannot exceed 40 characters.'
                    },
                    email: {
                        required: 'Please enter your email address.',
                        email: 'Please enter a valid email address.',
                        maxlength: 'Email cannot exceed 40 characters.'
                    },
                    phone: {
                        required: 'Please enter your phone number.',
                        validPhone: 'Please enter a valid phone number.'
                    },
                    message: {
                        required: 'Please tell us how we can help.',
                        maxlength: 'Message cannot exceed 500 characters.'
                    }
                },
                errorElement: 'span',
                errorPlacement: function (error, element) {
                    const input = $(element);
                    let field = input.closest('.bwc-field');

                    if (!field.length) {
                        field = input.parent();
                    }

                    const errorId = input.attr('name') + '-error';
                    const describedBy = input.attr('aria-describedby');

                    error.attr('id', errorId).appendTo(field);
                    input.attr('aria-invalid', 'true');
                    input.attr('aria-describedby', describedBy ? describedBy + ' ' + errorId : errorId);
                },
                success: function (label, element) {
                    const input = $(element);
                    const errorId = label.attr('id');
                    const describedBy = (input.attr('aria-describedby') || '')
                        .split(' ')
                        .filter(function (id) { return id && id !== errorId; })
                        .join(' ');

                    input.removeAttr('aria-invalid');
                    if (describedBy) {
                        input.attr('aria-describedby', describedBy);
                    } else {
                        input.removeAttr('aria-describedby');
                    }
                    label.remove();
                },
                submitHandler: function () {
                    const dialCode = form.querySelector('.iti__selected-dial-code')?.textContent.trim() || '';
                    const fullNumber = iti.getNumber() || (dialCode + phoneInput.value);
                    const formData = new FormData(form);
                    formData.set('phone', fullNumber);

                    submitButton.disabled = true;
                    submitButton.setAttribute('aria-busy', 'true');
                    statusMessage.textContent = 'Sending your message…';
                    $('#processing-spinner').show();

                    axios.post('{{ url('submit_requests') }}', formData)
                        .then(function (response) {
                            const result = response.data;
                            $('#processing-spinner').hide();

                            if (result.success) {
                                statusMessage.textContent = 'Message sent. Taking you to the confirmation page…';
                                successSweetAlert(result.message);
                                resetCaptcha();
                                setTimeout(function () {
                                    window.location.href = '{{ url('thankyou') }}';
                                }, 1000);
                                return;
                            }

                            submitButton.disabled = false;
                            submitButton.removeAttribute('aria-busy');
                            statusMessage.textContent = '';
                            resetCaptcha();

                            if (result.errors && result.errors['g-recaptcha-response']) {
                                WrongSweetAlert('Verification failed. Please complete the CAPTCHA again.');
                            } else {
                                somethingWentWrongSweetAlert(result.message || 'Please try again.');
                            }
                        })
                        .catch(function (error) {
                            const errors = error.response && error.response.data && error.response.data.errors;
                            $('#processing-spinner').hide();
                            submitButton.disabled = false;
                            submitButton.removeAttribute('aria-busy');
                            statusMessage.textContent = '';
                            resetCaptcha();

                            if (errors && errors['g-recaptcha-response']) {
                                WrongSweetAlert('Verification failed. Please complete the CAPTCHA again.');
                                return;
                            }

                            somethingWentWrongSweetAlert(firstErrorMessage(errors));
                        });
                }
            });
        });
    </script>
@endpush
