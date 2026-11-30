@php
    $readTime = fn ($content) => max(1, (int) ceil(str_word_count(strip_tags((string) $content)) / 200));
    $excerpt = fn ($content, $limit = 120) => Str::limit(strip_tags((string) $content), $limit);
    $featuredIds = $topThree->pluck('id')->all();
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Bwagen :: Blog</title>

    <!-- Google font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href='{{ asset('web/js/mainmenu/bootstrap.min.css') }}' rel="stylesheet">

    <!-- CSS -->
    <link href='{{ asset('web/css/blog.min.css') }}' rel="stylesheet">

    <!-- Font Awesome Icon -->
    <link rel="stylesheet" href="{{ asset('web/font-awesome/css/font-awesome.min.css') }}">

    <!-- BWAGEN blog theme -->
    <style>
        :root {
            --bw-navy-900: #071b2b;
            --bw-navy: #0b263a;
            --bw-navy-700: #123a56;
            --bw-navy-600: #1b4a6b;
            --bw-red: #e31e25;
            --bw-red-dark: #c8102e;
            --bw-red-bright: #ff4d3d;
            --bw-amber: #ffb400;
            --bw-amber-soft: #ffc233;
            --bw-steel: #8fa3b8;
            --bw-ink: #14293c;
            --bw-text: #46586c;
            --bw-bg: #f4f7fb;
            --bw-surface: #ffffff;
            --bw-line: #dde5ee;
            --bw-red-gradient: linear-gradient(135deg, #ff4d3d 0%, #c8102e 100%);
            --bw-navy-gradient: linear-gradient(150deg, #123a56 0%, #071b2b 100%);
            --bw-shadow-card: 0 2px 10px rgba(11, 38, 58, .07);
            --bw-shadow-lift: 0 16px 32px rgba(11, 38, 58, .16);
        }

        .bwp-page {
            background: var(--bw-bg);
            color: var(--bw-text);
            font-family: 'Barlow', 'Muli', sans-serif;
            font-size: 16px;
        }

        .bwp-page h1, .bwp-page h2, .bwp-page h3, .bwp-page h4, .bwp-page h5, .bwp-page h6 {
            font-family: 'Barlow Condensed', 'Montserrat', sans-serif;
        }

        .bwp-wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 18px;
        }

        /* bootstrap.min.css loaded here is a trimmed build without this helper */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .bwp-tag {
            display: inline-block;
            background: var(--bw-red-gradient);
            color: #fff;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1.6px;
            line-height: 1;
            padding: 6px 11px 7px;
            border-radius: 4px;
            text-transform: uppercase;
        }

        .bwp-tag:hover {
            color: #fff;
            filter: brightness(1.08);
        }

        .bwp-meta {
            display: flex;
            flex-wrap: wrap;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 6px 14px;
            font-size: 13px;
            letter-spacing: .3px;
            color: var(--bw-steel);
        }

        .bwp-meta li {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin: 0;
            padding: 0;
            line-height: 1.4;
        }

        .bwp-meta li + li::before {
            content: "";
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: currentColor;
            opacity: .45;
            margin-right: 10px;
        }

        .bwp-meta a {
            color: inherit;
            font-weight: 600;
        }

        .bwp-meta i {
            font-size: 12px;
        }

        .bwp-meta--light,
        .bwp-meta--light a {
            color: rgba(255, 255, 255, .82);
        }

        /* ---------- Hero ---------- */
        .bwp-hero {
            position: relative;
            overflow: hidden;
            background: var(--bw-navy-gradient);
            color: #eaf1f8;
            padding: 52px 0 44px;
        }

        .bwp-hero::before {
            content: "";
            position: absolute;
            right: -120px;
            top: -140px;
            width: 420px;
            height: 420px;
            background: radial-gradient(circle, rgba(227, 30, 37, .38) 0%, rgba(227, 30, 37, 0) 68%);
            pointer-events: none;
        }

        .bwp-hero::after {
            content: "";
            position: absolute;
            left: -60px;
            bottom: -180px;
            width: 340px;
            height: 340px;
            background: radial-gradient(circle, rgba(255, 180, 0, .22) 0%, rgba(255, 180, 0, 0) 70%);
            pointer-events: none;
        }

        .bwp-hero-inner {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(280px, .85fr);
            gap: 34px;
            align-items: center;
        }

        .bwp-kicker {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--bw-amber);
            margin: 0 0 12px;
        }

        .bwp-kicker::before {
            content: "";
            width: 34px;
            height: 3px;
            background: var(--bw-red-gradient);
            border-radius: 2px;
        }

        .bwp-hero h1 {
            margin: 0 0 14px;
            font-size: 48px;
            line-height: 1.04;
            font-weight: 800;
            letter-spacing: .6px;
            text-transform: uppercase;
            color: #fff;
        }

        .bwp-hero h1 span {
            color: var(--bw-red-bright);
        }

        .bwp-lead {
            max-width: 620px;
            margin: 0 0 20px;
            font-size: 17px;
            line-height: 1.6;
            color: #c3d2e0;
        }

        .bwp-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .bwp-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border: 1px solid rgba(255, 255, 255, .22);
            background: rgba(255, 255, 255, .07);
            color: #eaf1f8;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: .4px;
            padding: 8px 14px;
            border-radius: 30px;
            transition: background .2s ease, border-color .2s ease, color .2s ease;
        }

        .bwp-chip b {
            font-weight: 700;
            color: var(--bw-amber);
        }

        .bwp-chip:hover,
        .bwp-chip:focus-visible {
            background: var(--bw-red-gradient);
            border-color: transparent;
            color: #fff;
        }

        .bwp-search-card {
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 16px;
            padding: 20px;
        }

        .bwp-search-card h2 {
            margin: 0 0 4px;
            font-size: 22px;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: #fff;
        }

        .bwp-search-card p {
            margin: 0 0 14px;
            font-size: 14px;
            color: #b9c9d9;
        }

        .bwp-search {
            display: flex;
            gap: 10px;
        }

        .bwp-search .bwp-input {
            flex: 1 1 auto;
            min-width: 0;
        }

        .bwp-input {
            height: 46px;
            padding: 0 14px;
            border: 1px solid var(--bw-line);
            border-radius: 10px;
            background: #fff;
            color: var(--bw-ink);
            font-family: inherit;
            font-size: 15px;
            width: 100%;
        }

        .bwp-input::placeholder {
            color: #93a5b7;
        }

        .bwp-input:focus {
            outline: none;
            border-color: var(--bw-red);
            box-shadow: 0 0 0 3px rgba(227, 30, 37, .16);
        }

        .bwp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 46px;
            padding: 0 22px;
            border: 0;
            border-radius: 10px;
            background: var(--bw-red-gradient);
            color: #fff;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            cursor: pointer;
            white-space: nowrap;
            box-shadow: 0 8px 18px rgba(200, 16, 46, .28);
            transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
        }

        .bwp-btn:hover,
        .bwp-btn:focus-visible {
            color: #fff;
            transform: translateY(-2px);
            filter: brightness(1.06);
            box-shadow: 0 12px 24px rgba(200, 16, 46, .34);
        }

        .bwp-btn--block {
            width: 100%;
        }

        .bwp-btn--ghost {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, .45);
            box-shadow: none;
        }

        /* ---------- Section headings ---------- */
        .bwp-section {
            padding: 42px 0 8px;
        }

        .bwp-section:last-of-type {
            padding-bottom: 46px;
        }

        .bwp-sec-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
            padding-bottom: 12px;
            border-bottom: 2px solid var(--bw-line);
        }

        .bwp-sec-head h2 {
            position: relative;
            margin: 0;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
            color: var(--bw-ink);
        }

        .bwp-sec-head h2::after {
            content: "";
            display: block;
            width: 56px;
            height: 4px;
            margin-top: 7px;
            border-radius: 2px;
            background: var(--bw-red-gradient);
        }

        .bwp-sec-note {
            margin: 0;
            font-size: 14px;
            color: var(--bw-steel);
        }

        /* ---------- Featured ---------- */
        .bwp-featured {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(0, 1fr);
            gap: 18px;
            align-items: stretch;
        }

        .bwp-featured--solo {
            grid-template-columns: minmax(0, 1fr);
        }

        .bwp-shot {
            display: block;
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            background: var(--bw-navy);
            box-shadow: var(--bw-shadow-card);
            isolation: isolate;
        }

        .bwp-shot > img {
            position: absolute;
            inset: 0;
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }

        .bwp-shot::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(7, 27, 43, .05) 0%, rgba(7, 27, 43, .55) 45%, rgba(7, 27, 43, .93) 100%);
        }

        .bwp-shot:hover img,
        .bwp-shot:focus-visible img {
            transform: scale(1.05);
        }

        .bwp-shot-body {
            position: absolute;
            inset: auto 0 0 0;
            z-index: 1;
            padding: 22px;
        }

        .bwp-shot-title {
            margin: 12px 0 8px;
            font-size: 27px;
            line-height: 1.15;
            font-weight: 700;
            letter-spacing: .4px;
            color: #fff;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .bwp-shot--main {
            min-height: 460px;
        }

        .bwp-shot--main .bwp-shot-title {
            font-size: 36px;
        }

        .bwp-shot--main:hover::after {
            background: linear-gradient(180deg, rgba(7, 27, 43, .05) 0%, rgba(7, 27, 43, .5) 45%, rgba(7, 27, 43, .95) 100%);
        }

        .bwp-shot-excerpt {
            margin: 0 0 12px;
            max-width: 640px;
            color: #cddaea;
            font-size: 15px;
            line-height: 1.55;
        }

        .bwp-stack {
            display: grid;
            gap: 18px;
            grid-auto-rows: 1fr;
        }

        .bwp-shot--side {
            min-height: 200px;
        }

        .bwp-shot--side .bwp-shot-body {
            padding: 18px;
        }

        .bwp-shot--side .bwp-shot-title {
            font-size: 22px;
            -webkit-line-clamp: 2;
            margin-bottom: 10px;
        }

        /* ---------- Two column body ---------- */
        .bwp-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 340px);
            gap: 26px;
            align-items: start;
        }

        .bwp-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 18px;
        }

        .bwp-card {
            display: flex;
            flex-direction: column;
            background: var(--bw-surface);
            border: 1px solid var(--bw-line);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: var(--bw-shadow-card);
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }

        .bwp-card:hover {
            transform: translateY(-5px);
            border-color: #c9d7e6;
            box-shadow: var(--bw-shadow-lift);
        }

        .bwp-card-media {
            display: block;
            position: relative;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: #e6ecf4;
        }

        .bwp-card-media img {
            position: absolute;
            inset: 0;
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .45s ease;
        }

        .bwp-card:hover .bwp-card-media img {
            transform: scale(1.06);
        }

        .bwp-card-body {
            display: flex;
            flex-direction: column;
            gap: 9px;
            padding: 16px 17px 18px;
            flex: 1 1 auto;
        }

        .bwp-card-title {
            margin: 0;
            font-size: 21px;
            line-height: 1.2;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .bwp-card-title a {
            color: var(--bw-ink);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color .18s ease;
        }

        .bwp-card-title a:hover {
            color: var(--bw-red);
        }

        .bwp-card-excerpt {
            margin: 0;
            font-size: 14.5px;
            line-height: 1.55;
            color: var(--bw-text);
        }

        .bwp-card .bwp-meta {
            margin-top: auto;
            padding-top: 4px;
        }

        /* ---------- Sidebar ---------- */
        .bwp-aside {
            display: grid;
            gap: 18px;
            position: sticky;
            top: 18px;
        }

        .bwp-widget {
            background: var(--bw-surface);
            border: 1px solid var(--bw-line);
            border-radius: 14px;
            padding: 18px;
            box-shadow: var(--bw-shadow-card);
        }

        .bwp-widget-title {
            margin: 0 0 14px;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
            color: var(--bw-ink);
        }

        .bwp-widget-title::after {
            content: "";
            display: block;
            width: 40px;
            height: 3px;
            margin-top: 6px;
            border-radius: 2px;
            background: var(--bw-red-gradient);
        }

        .bwp-widget--navy {
            background: var(--bw-navy-gradient);
            border-color: transparent;
            color: #cbd8e6;
        }

        .bwp-widget--navy .bwp-widget-title {
            color: #fff;
        }

        .bwp-widget--navy .bwp-widget-title::after {
            background: var(--bw-amber);
        }

        .bwp-news-copy {
            margin: 0 0 12px;
            font-size: 14.5px;
            line-height: 1.55;
        }

        .bwp-news-form {
            display: grid;
            gap: 10px;
        }

        .bwp-news-form span.error {
            color: var(--bw-amber-soft, #ffc233);
            font-size: 13px;
            margin-top: -4px;
        }

        .bwp-pop {
            display: grid;
            gap: 14px;
        }

        .bwp-pop-item {
            display: grid;
            grid-template-columns: 78px minmax(0, 1fr);
            gap: 12px;
            align-items: start;
            padding-bottom: 14px;
            border-bottom: 1px dashed var(--bw-line);
        }

        .bwp-pop-item:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .bwp-pop-item a.bwp-pop-img {
            display: block;
            position: relative;
            aspect-ratio: 1 / 1;
            border-radius: 10px;
            overflow: hidden;
            background: #e6ecf4;
        }

        .bwp-pop-img img {
            position: absolute;
            inset: 0;
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .bwp-pop-item:hover .bwp-pop-img img {
            transform: scale(1.08);
        }

        .bwp-pop-cat {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--bw-red);
        }

        a.bwp-pop-cat:hover,
        a.bwp-pop-cat:focus-visible {
            color: var(--bw-red-dark);
            text-decoration: none;
        }

        .bwp-pop-title {
            margin: 3px 0 4px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 17px;
            line-height: 1.22;
            font-weight: 700;
        }

        .bwp-pop-title a {
            color: var(--bw-ink);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .bwp-pop-title a:hover {
            color: var(--bw-red);
        }

        .bwp-pop-meta {
            font-size: 12.5px;
            color: var(--bw-steel);
        }

        .bwp-topics {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .bwp-topics li + li {
            margin-top: 2px;
        }

        .bwp-topics a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 10px;
            border-radius: 9px;
            color: var(--bw-text);
            font-size: 15px;
            font-weight: 600;
            transition: background .18s ease, color .18s ease;
        }

        .bwp-topics a:hover,
        .bwp-topics a:focus-visible {
            background: #eef3f9;
            color: var(--bw-red);
        }

        .bwp-topics span {
            min-width: 26px;
            padding: 2px 8px;
            border-radius: 20px;
            background: var(--bw-bg);
            color: var(--bw-navy-700);
            font-size: 12.5px;
            font-weight: 700;
            text-align: center;
        }

        .bwp-cta-widget {
            text-align: left;
        }

        .bwp-cta-widget p {
            margin: 0 0 14px;
            font-size: 14.5px;
            line-height: 1.55;
        }

        .bwp-widget--navy .bwp-btn--ghost {
            margin-top: 10px;
        }

        /* ---------- Closing band ---------- */
        .bwp-band {
            background: var(--bw-navy-700);
            border-top: 4px solid var(--bw-red);
            padding: 34px 0;
            margin-top: 20px;
        }

        .bwp-band-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
        }

        .bwp-band h2 {
            margin: 0 0 6px;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
            color: #fff;
        }

        .bwp-band p {
            margin: 0;
            color: #c3d2e0;
            font-size: 15px;
        }

        .bwp-band-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        /* ---------- Empty state ---------- */
        .bwp-empty {
            background: var(--bw-surface);
            border: 1px dashed var(--bw-line);
            border-radius: 14px;
            padding: 42px 24px;
            text-align: center;
        }

        .bwp-empty i {
            font-size: 34px;
            color: var(--bw-steel);
        }

        .bwp-empty h3 {
            margin: 12px 0 6px;
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: var(--bw-ink);
        }

        .bwp-empty p {
            margin: 0 0 18px;
            color: var(--bw-text);
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 1080px) {
            .bwp-layout {
                grid-template-columns: minmax(0, 1fr);
            }

            .bwp-aside {
                position: static;
                grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            }
        }

        @media (max-width: 860px) {
            .bwp-hero-inner {
                grid-template-columns: minmax(0, 1fr);
            }

            .bwp-hero h1 {
                font-size: 38px;
            }

            .bwp-featured {
                grid-template-columns: minmax(0, 1fr);
            }

            .bwp-shot--main {
                min-height: 340px;
            }

            .bwp-shot--side {
                min-height: 240px;
            }
        }

        @media (max-width: 560px) {
            .bwp-hero {
                padding: 38px 0 32px;
            }

            .bwp-hero h1 {
                font-size: 31px;
            }

            .bwp-search {
                flex-direction: column;
            }

            .bwp-section {
                padding-top: 30px;
            }

            .bwp-sec-head h2 {
                font-size: 25px;
            }

            .bwp-shot-title,
            .bwp-shot--main .bwp-shot-title {
                font-size: 22px;
            }

            .bwp-shot--main,
            .bwp-shot--side {
                min-height: 280px;
            }

            .bwp-shot-excerpt {
                display: none;
            }

            .bwp-band-inner {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .bwp-page *,
            .bwp-page *::after,
            .bwp-page *::before {
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
</head>

<body class="bwp-page">
    <!-- HEADER -->
    @include('site.partials.blog_header')
    <!-- HEADER -->

    <!-- HERO -->
    <section class="bwp-hero">
        <div class="bwp-wrap bwp-hero-inner">
            <div>
                <p class="bwp-kicker">Bwagen Blog</p>
                <h1>Car guides, deals <span>&amp;</span> market insight</h1>
                <p class="bwp-lead">
                    Import guides, price and duty breakdowns, model reviews and buying tips from the Bwagen team —
                    written to help you choose the right car with confidence.
                </p>
                @if ($categories->isNotEmpty())
                    <div class="bwp-chips">
                        @foreach ($categories as $category)
                            <a class="bwp-chip" href="{{ url('blog/category/' . $category->id) }}">
                                {{ ucwords($category->name) }}
                                <b>{{ $category->blogs_count }}</b>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bwp-search-card">
                <h2>Search the blog</h2>
                <p>Look up a model, a topic or anything we have written about.</p>
                <form class="bwp-search" method="GET" action="{{ url('blogs_search') }}">
                    <label class="sr-only" for="blog-search">Search the blog</label>
                    <input class="bwp-input" id="blog-search" name="search" type="search"
                        placeholder="e.g. Fuel type, mileage, import duty">
                    <button class="bwp-btn" type="submit">
                        <i class="fa fa-search"></i> Search
                    </button>
                </form>
            </div>
        </div>
    </section>
    <!-- /HERO -->

    @if ($topThree->isEmpty() && $recent->isEmpty())
        <div class="bwp-wrap bwp-section">
            <div class="bwp-empty">
                <i class="fa fa-newspaper-o"></i>
                <h3>No posts yet</h3>
                <p>New articles are on the way. Meanwhile, browse the available cars.</p>
                <a class="bwp-btn" href="{{ url('/listings') }}">Browse cars</a>
            </div>
        </div>
    @else
        <!-- FEATURED -->
        @if ($topThree->isNotEmpty())
            <section class="bwp-section">
                <div class="bwp-wrap">
                    <div class="bwp-sec-head">
                        <h2>Trending this month</h2>
                        <p class="bwp-sec-note">The posts our readers open the most</p>
                    </div>

                    <div class="bwp-featured{{ count($topThree) > 1 ? '' : ' bwp-featured--solo' }}">
                        <a class="bwp-shot bwp-shot--main" href="{{ url('blog/details/' . $topThree[0]->id) }}">
                            <img src="{{ asset('uploads/blog/images/' . $topThree[0]->image) }}"
                                alt="{{ $topThree[0]->title }}">
                            <div class="bwp-shot-body">
                                @if ($topThree[0]->category)
                                    <span class="bwp-tag">{{ ucwords($topThree[0]->category->name) }}</span>
                                @endif
                                <h3 class="bwp-shot-title">{{ $topThree[0]->title }}</h3>
                                <p class="bwp-shot-excerpt">{{ $excerpt($topThree[0]->content, 165) }}</p>
                                <ul class="bwp-meta bwp-meta--light">
                                    <li>{{ $topThree[0]->created_at->format('d M Y') }}</li>
                                    <li><i class="fa fa-eye"></i> {{ number_format($topThree[0]->views) }} views</li>
                                    <li><i class="fa fa-clock-o"></i> {{ $readTime($topThree[0]->content) }} min read</li>
                                </ul>
                            </div>
                        </a>

                        @if (count($topThree) > 1)
                            <div class="bwp-stack">
                                @foreach ($topThree->slice(1) as $post)
                                    <a class="bwp-shot bwp-shot--side" href="{{ url('blog/details/' . $post->id) }}">
                                        <img src="{{ asset('uploads/blog/images/' . $post->image) }}"
                                            alt="{{ $post->title }}">
                                        <div class="bwp-shot-body">
                                            @if ($post->category)
                                                <span class="bwp-tag">{{ ucwords($post->category->name) }}</span>
                                            @endif
                                            <h3 class="bwp-shot-title">{{ $post->title }}</h3>
                                            <ul class="bwp-meta bwp-meta--light">
                                                <li>{{ $post->created_at->format('d M Y') }}</li>
                                                <li><i class="fa fa-eye"></i> {{ number_format($post->views) }}</li>
                                            </ul>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif
        <!-- /FEATURED -->

        <!-- LATEST + SIDEBAR -->
        <div class="bwp-section">
            <div class="bwp-wrap bwp-layout">
                <div>
                    <div class="bwp-sec-head">
                        <h2>Latest posts</h2>
                        <p class="bwp-sec-note">{{ $recent->count() }} new {{ Str::plural('article', $recent->count()) }}
                        </p>
                    </div>

                    @if ($recent->isNotEmpty())
                        <div class="bwp-cards">
                            @foreach ($recent as $post)
                                <article class="bwp-card">
                                    <a class="bwp-card-media" href="{{ url('blog/details/' . $post->id) }}">
                                        <img src="{{ asset('uploads/blog/images/' . $post->image) }}"
                                            alt="{{ $post->title }}" loading="lazy">
                                    </a>
                                    <div class="bwp-card-body">
                                        @if ($post->category)
                                            <a class="bwp-pop-cat"
                                                href="{{ url('blog/category/' . $post->category->id) }}">{{ ucwords($post->category->name) }}</a>
                                        @endif
                                        <h3 class="bwp-card-title">
                                            <a href="{{ url('blog/details/' . $post->id) }}">{{ $post->title }}</a>
                                        </h3>
                                        <p class="bwp-card-excerpt">{{ $excerpt($post->content) }}</p>
                                        <ul class="bwp-meta">
                                            <li>{{ $post->created_at->format('d M Y') }}</li>
                                            <li><i class="fa fa-eye"></i> {{ number_format($post->views) }}</li>
                                            <li><i class="fa fa-clock-o"></i> {{ $readTime($post->content) }} min</li>
                                        </ul>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="bwp-empty">
                            <i class="fa fa-newspaper-o"></i>
                            <h3>Nothing new right now</h3>
                            <p>The trending posts above are the latest published articles.</p>
                        </div>
                    @endif
                </div>

                <aside class="bwp-aside">
                    <div class="bwp-widget bwp-widget--navy">
                        <h3 class="bwp-widget-title">Newsletter</h3>
                        <p class="bwp-news-copy">Get new guides, price drops and offers in your inbox.</p>
                        <form id="news_post" class="bwp-news-form">
                            <label class="sr-only" for="email">Email address</label>
                            <input class="bwp-input" id="email" name="email" type="email"
                                placeholder="Enter Your Email">
                            <button type="submit" class="bwp-btn bwp-btn--block">Subscribe</button>
                        </form>
                    </div>

                    @if ($popular->isNotEmpty())
                        <div class="bwp-widget">
                            <h3 class="bwp-widget-title">Most read</h3>
                            <div class="bwp-pop">
                                @foreach ($popular as $post)
                                    <div class="bwp-pop-item">
                                        <a class="bwp-pop-img" href="{{ url('blog/details/' . $post->id) }}">
                                            <img src="{{ asset('uploads/blog/images/' . $post->image) }}"
                                                alt="{{ $post->title }}" loading="lazy">
                                        </a>
                                        <div>
                                            @if ($post->category)
                                                <span class="bwp-pop-cat">{{ ucwords($post->category->name) }}</span>
                                            @endif
                                            <h4 class="bwp-pop-title">
                                                <a href="{{ url('blog/details/' . $post->id) }}">{{ $post->title }}</a>
                                            </h4>
                                            <span class="bwp-pop-meta">
                                                {{ $post->created_at->format('d M Y') }}
                                                · <i class="fa fa-eye"></i> {{ number_format($post->views) }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($categories->isNotEmpty())
                        <div class="bwp-widget">
                            <h3 class="bwp-widget-title">Browse topics</h3>
                            <ul class="bwp-topics">
                                @foreach ($categories as $category)
                                    <li>
                                        <a href="{{ url('blog/category/' . $category->id) }}">
                                            {{ ucwords($category->name) }}
                                            <span>{{ $category->blogs_count }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="bwp-widget bwp-widget--navy bwp-cta-widget">
                        <h3 class="bwp-widget-title">Ready to buy?</h3>
                        <p>Browse live stock, compare mileage and year, or talk to the Bwagen team about the car you
                            want.</p>
                        <a class="bwp-btn bwp-btn--block" href="{{ url('/listings') }}">Browse cars</a>
                        <a class="bwp-btn bwp-btn--ghost bwp-btn--block" href="{{ url('/contact-us') }}">
                            <i class="fa fa-envelope-o"></i> Talk to us
                        </a>
                    </div>
                </aside>
            </div>
        </div>
        <!-- /LATEST + SIDEBAR -->
    @endif

    <!-- CLOSING BAND -->
    <section class="bwp-band">
        <div class="bwp-wrap bwp-band-inner">
            <div>
                <h2>Read the guide, then pick the car</h2>
                <p>How to buy, financing and import steps explained before you place an order.</p>
            </div>
            <div class="bwp-band-actions">
                <a class="bwp-btn" href="{{ url('/how-to-buy') }}">How to buy</a>
                <a class="bwp-btn bwp-btn--ghost" href="{{ url('/listings') }}">See all cars</a>
                <a class="bwp-btn bwp-btn--ghost" href="{{ url('/faq') }}">FAQs</a>
            </div>
        </div>
    </section>
    <!-- /CLOSING BAND -->

    <!-- FOOTER -->
    @include('site.partials.blog_footer')
    <!-- /FOOTER -->
</body>

</html>
