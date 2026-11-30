@extends('layouts.web.app')

@section('OptionalCSS')
<style>
    /* ---------- FAQ intro ---------- */
    .faq-hero {
        background: linear-gradient(180deg, #e9eef5 0%, #f8fafc 100%);
        border-bottom: 1px solid var(--bw-line);
        padding: 44px 0 38px;
    }

    .faq-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--bw-red-gradient);
        color: #fff;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 6px 14px;
        border-radius: 30px;
        box-shadow: 0 6px 16px rgba(200, 16, 46, 0.3);
    }

    .faq-title {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 46px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--bw-ink);
        margin: 14px 0 8px;
        line-height: 1.05;
    }

    .faq-title span {
        color: var(--bw-red);
    }

    .faq-lead {
        max-width: 640px;
        color: var(--bw-text);
        font-size: 16px;
        margin-bottom: 18px;
    }

    .faq-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .faq-stats span {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        border: 1px solid var(--bw-line);
        border-radius: 30px;
        padding: 7px 16px;
        font-size: 13px;
        font-weight: 600;
        color: var(--bw-ink);
        box-shadow: var(--bw-shadow-card);
    }

    .faq-stats .fa {
        color: var(--bw-red);
    }

    /* ---------- Layout & sidebar ---------- */
    .faq-layout {
        padding: 36px 15px 10px;
    }

    .faq-side {
        position: sticky;
        top: 86px;
    }

    .faq-search {
        position: relative;
        margin-bottom: 14px;
    }

    .faq-search .fa-search {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--bw-steel);
        pointer-events: none;
    }

    .faq-search input {
        width: 100%;
        height: 46px;
        border: 1px solid #c9d4e0;
        border-radius: 10px;
        background: #fff;
        padding: 0 40px 0 38px;
        font-family: 'Barlow', sans-serif;
        font-size: 14.5px;
        color: var(--bw-ink);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .faq-search input:focus {
        outline: none;
        border-color: var(--bw-red);
        box-shadow: 0 0 0 3px rgba(227, 30, 37, 0.14);
    }

    .faq-search button {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        display: none;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border: 0;
        border-radius: 50%;
        background: var(--bw-bg);
        color: var(--bw-text);
        cursor: pointer;
    }

    .faq-search button:hover {
        background: var(--bw-red);
        color: #fff;
    }

    .faq-cats {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 18px;
    }

    .faq-cat {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        text-align: left;
        background: #fff;
        border: 1px solid var(--bw-line);
        border-radius: 10px;
        padding: 11px 14px;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 16px;
        font-weight: 600;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: var(--bw-ink);
        cursor: pointer;
        transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease, color 0.2s ease;
    }

    .faq-cat .fa {
        color: var(--bw-red);
        width: 18px;
        text-align: center;
    }

    .faq-cat span {
        margin-left: auto;
        background: var(--bw-bg);
        border-radius: 20px;
        padding: 2px 10px;
        font-size: 13px;
        color: var(--bw-text);
    }

    .faq-cat:hover {
        transform: translateX(3px);
        border-color: rgba(227, 30, 37, 0.4);
    }

    .faq-cat.active {
        background: var(--bw-navy-gradient);
        border-color: var(--bw-navy);
        color: #fff;
        box-shadow: 0 8px 20px rgba(7, 27, 43, 0.28);
    }

    .faq-cat.active .fa {
        color: var(--bw-amber-soft);
    }

    .faq-cat.active span {
        background: rgba(255, 255, 255, 0.14);
        color: var(--bw-amber-soft);
    }

    .faq-help {
        background: var(--bw-navy-gradient);
        border-radius: 14px;
        border-top: 3px solid var(--bw-red);
        padding: 22px;
        color: #dbe6f2;
        box-shadow: 0 14px 30px rgba(7, 27, 43, 0.3);
    }

    .faq-help-ico {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 194, 51, 0.16);
        color: var(--bw-amber-soft);
        font-size: 20px;
        margin-bottom: 12px;
    }

    .faq-help h3 {
        color: #fff;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 24px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .faq-help p {
        font-size: 13.5px;
        margin-bottom: 14px;
    }

    .faq-help .KI-btn {
        width: 100%;
        font-size: 16px;
    }

    .faq-help-mail {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 12px;
        color: var(--bw-amber-soft);
        font-size: 14px;
        font-weight: 600;
    }

    .faq-help-mail:hover {
        color: #fff;
    }

    /* ---------- Toolbar ---------- */
    .faq-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 18px;
    }

    .faq-count {
        color: var(--bw-text);
        font-size: 14px;
        font-weight: 600;
    }

    .faq-tools {
        display: flex;
        gap: 8px;
    }

    .faq-tools button {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #fff;
        border: 1px solid var(--bw-line);
        border-radius: 8px;
        padding: 7px 13px;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--bw-ink);
        cursor: pointer;
        transition: border-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .faq-tools button:hover {
        border-color: var(--bw-red);
        color: var(--bw-red);
        transform: translateY(-1px);
    }

    /* ---------- Groups & accordion ---------- */
    .faq-group {
        margin-bottom: 26px;
        scroll-margin-top: 96px;
    }

    .faq-group[hidden],
    .faq-item[hidden] {
        display: none;
    }

    .faq-group-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .faq-group-head .fa {
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: var(--bw-red-gradient);
        color: #fff;
        font-size: 15px;
        box-shadow: 0 6px 14px rgba(200, 16, 46, 0.3);
    }

    .faq-group-head h2 {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 24px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--bw-ink);
        margin: 0;
    }

    .faq-group-line {
        flex: 1;
        height: 2px;
        border-radius: 2px;
        background: linear-gradient(90deg, var(--bw-line), transparent);
    }

    .faq-item {
        background: #fff;
        border: 1px solid var(--bw-line);
        border-radius: 12px;
        margin-bottom: 10px;
        overflow: hidden;
        scroll-margin-top: 96px;
        box-shadow: var(--bw-shadow-card);
        transition: border-color 0.25s ease, box-shadow 0.25s ease;
        animation: bwFadeUp 0.5s cubic-bezier(0.22, 0.61, 0.36, 1) both;
    }

    .faq-group .faq-item:nth-child(2) { animation-delay: 0.05s; }
    .faq-group .faq-item:nth-child(3) { animation-delay: 0.10s; }
    .faq-group .faq-item:nth-child(4) { animation-delay: 0.15s; }

    .faq-item.open {
        border-color: rgba(227, 30, 37, 0.45);
        box-shadow: 0 12px 28px rgba(11, 38, 58, 0.12);
    }

    .faq-q {
        display: flex;
        align-items: center;
        gap: 14px;
        width: 100%;
        text-align: left;
        background: transparent;
        border: 0;
        padding: 16px 18px;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .faq-q:hover {
        background: #f8fafc;
    }

    .faq-num {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 18px;
        font-weight: 800;
        color: var(--bw-red);
        letter-spacing: 1px;
        flex: 0 0 30px;
    }

    .faq-q-text {
        flex: 1;
        font-family: 'Barlow', sans-serif;
        font-size: 16px;
        font-weight: 600;
        color: var(--bw-ink);
        transition: color 0.2s ease;
    }

    .faq-q:hover .faq-q-text {
        color: var(--bw-red);
    }

    .faq-chev {
        flex: 0 0 30px;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--bw-bg);
        color: var(--bw-text);
        font-size: 12px;
        transition: transform 0.3s ease, background 0.3s ease, color 0.3s ease;
    }

    .faq-item.open .faq-chev {
        transform: rotate(180deg);
        background: var(--bw-red-gradient);
        color: #fff;
    }

    .faq-a {
        height: 0;
        overflow: hidden;
        transition: height 0.35s ease;
    }

    .faq-a-in {
        padding: 0 18px 18px 62px;
        color: var(--bw-text);
        font-size: 14.5px;
    }

    .faq-a-in ul,
    .faq-a-in ol {
        padding-left: 0;
        list-style: none;
        margin: 0 0 8px;
    }

    .faq-a-in li {
        position: relative;
        padding-left: 26px;
        margin-bottom: 8px;
    }

    .faq-a-in li::before {
        content: "\f058";
        font-family: "FontAwesome";
        position: absolute;
        left: 0;
        top: 1px;
        color: var(--bw-red);
    }

    .faq-a-in strong {
        color: var(--bw-ink);
    }

    .faq-a-in p {
        margin: 6px 0 0;
        color: var(--bw-text);
    }

    .faq-a-in a {
        color: var(--bw-red);
        font-weight: 600;
    }

    .faq-a-in a:hover {
        color: var(--bw-red-dark);
        text-decoration: underline;
    }

    .faq-pay {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 4px 0 10px;
    }

    .faq-pay span {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: var(--bw-bg);
        border: 1px solid var(--bw-line);
        border-radius: 10px;
        padding: 9px 14px;
        font-weight: 600;
        color: var(--bw-ink);
        font-size: 13.5px;
    }

    .faq-pay .fa {
        color: var(--bw-red);
        font-size: 16px;
    }

    .faq-note {
        font-size: 13px;
        color: var(--bw-steel);
    }

    .faq-empty {
        border: 2px dashed var(--bw-line);
        border-radius: 14px;
        background: #fff;
        text-align: center;
        padding: 44px 24px;
    }

    .faq-empty .fa-search {
        font-size: 34px;
        color: var(--bw-steel);
        margin-bottom: 12px;
    }

    .faq-empty h3 {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 24px;
        font-weight: 700;
        color: var(--bw-ink);
        margin-bottom: 6px;
    }

    .faq-empty h3 span {
        color: var(--bw-red);
    }

    .faq-empty p {
        color: var(--bw-text);
        margin-bottom: 16px;
    }

    /* ---------- Contact band ---------- */
    .faq-contact {
        margin-top: 30px;
        padding: 54px 0 60px;
        background:
            radial-gradient(800px 360px at 90% -10%, rgba(227, 30, 37, 0.28), transparent 60%),
            var(--bw-navy-gradient);
    }

    .faq-contact-info .faq-kicker {
        background: rgba(255, 194, 51, 0.16);
        color: var(--bw-amber-soft);
        box-shadow: none;
    }

    .faq-contact-info h2 {
        color: #fff;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 36px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin: 14px 0 8px;
    }

    .faq-contact-info > p {
        color: #b9c9da;
        font-size: 14.5px;
        margin-bottom: 20px;
    }

    .faq-contact-rows {
        list-style: none;
        padding: 0;
        margin: 0 0 18px;
    }

    .faq-contact-rows li {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 11px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .faq-contact-rows .fa {
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.08);
        color: var(--bw-amber-soft);
        font-size: 16px;
    }

    .faq-contact-rows strong {
        display: block;
        color: #8fa3b8;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .faq-contact-rows a,
    .faq-contact-rows span {
        color: #fff;
        font-size: 15px;
        font-weight: 600;
    }

    .faq-contact-rows a:hover {
        color: var(--bw-amber-soft);
    }

    .faq-banner {
        width: 100%;
        height: auto;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        box-shadow: 0 14px 30px rgba(7, 27, 43, 0.4);
    }

    .faq-form-card {
        background: #fff;
        border-radius: 16px;
        border-top: 4px solid var(--bw-red);
        padding: 28px 26px;
        box-shadow: 0 24px 60px rgba(7, 27, 43, 0.45);
    }

    .faq-label {
        display: block;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: var(--bw-text);
        margin-bottom: 5px;
    }

    .faq-form-card b.field-error {
        display: block;
        color: var(--bw-red);
        font-size: 12.5px;
        font-weight: 600;
        margin: -6px 0 8px;
    }

    .faq-form-card .form-control-KI {
        margin-bottom: 12px;
    }

    .faq-captcha {
        margin: 4px 0 14px;
    }

    .faq-submit-row {
        text-align: right;
    }

    /* ---------- Closing note ---------- */
    .faq-foot-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 30px 15px 44px;
        text-align: left;
    }

    .faq-foot-note .fa {
        color: var(--bw-red);
        font-size: 22px;
    }

    .faq-foot-note p {
        margin: 0;
        color: var(--bw-text);
        font-size: 14.5px;
        font-weight: 600;
        max-width: 760px;
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 991px) {
        .faq-side {
            position: static;
            margin-bottom: 22px;
        }

        .faq-cats {
            flex-direction: row;
            flex-wrap: wrap;
        }

        .faq-cat {
            width: auto;
            flex: 1 1 45%;
        }

        .faq-help {
            display: none;
        }

        .faq-title {
            font-size: 36px;
        }

        .faq-a-in {
            padding-left: 18px;
        }

        .faq-contact-info {
            margin-bottom: 26px;
        }

        .faq-banner {
            display: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .faq-item {
            animation: none;
        }

        .faq-a {
            transition: none;
        }
    }
</style>
@endsection

@section('content')
    <div id="faq-page">
        <section class="faq-hero">
            <div class="container">
                <span class="faq-kicker"><i class="fa fa-life-ring" aria-hidden="true"></i> Support Center</span>
                <h1 class="faq-title">Frequently Asked <span>Questions</span></h1>
                <p class="faq-lead">Buying, paying, shipping and tracking your vehicle from Japan — answered straight,
                    with no fine print. Can't find your answer? Our consultants reply within 24 hours.</p>
                <div class="faq-stats">
                    <span><i class="fa fa-comments-o" aria-hidden="true"></i> 7 answered topics</span>
                    <span><i class="fa fa-th-large" aria-hidden="true"></i> 4 categories</span>
                    <span><i class="fa fa-clock-o" aria-hidden="true"></i> Replies within 24h</span>
                </div>
            </div>
        </section>

        <div class="container faq-layout">
            <div class="row">
                <aside class="col-md-3">
                    <div class="faq-side">
                        <div class="faq-search">
                            <i class="fa fa-search" aria-hidden="true"></i>
                            <input id="faqSearch" type="search" placeholder="Search answers…"
                                aria-label="Search frequently asked questions" autocomplete="off">
                            <button id="faqSearchClear" type="button" aria-label="Clear search"><i
                                    class="fa fa-times" aria-hidden="true"></i></button>
                        </div>

                        <div class="faq-cats" id="faqCats">
                            <button type="button" class="faq-cat active" data-cat="all"><i class="fa fa-th-large"
                                    aria-hidden="true"></i> All topics <span>7</span></button>
                            <button type="button" class="faq-cat" data-cat="buying"><i class="fa fa-shopping-cart"
                                    aria-hidden="true"></i> Buying &amp; Inventory <span>3</span></button>
                            <button type="button" class="faq-cat" data-cat="payment"><i class="fa fa-credit-card"
                                    aria-hidden="true"></i> Payment <span>1</span></button>
                            <button type="button" class="faq-cat" data-cat="shipping"><i class="fa fa-ship"
                                    aria-hidden="true"></i> Shipping &amp; Tracking <span>1</span></button>
                            <button type="button" class="faq-cat" data-cat="support"><i class="fa fa-life-ring"
                                    aria-hidden="true"></i> Account &amp; Support <span>2</span></button>
                        </div>

                        <div class="faq-help">
                            <div class="faq-help-ico"><i class="fa fa-headphones" aria-hidden="true"></i></div>
                            <h3>Still stuck?</h3>
                            <p>Our consultants reply in under 24 hours, in six languages.</p>
                            <a class="KI-btn" href="https://wa.me/923408376090"><i class="fa fa-whatsapp"
                                    aria-hidden="true"></i> WhatsApp us</a>
                            <a class="faq-help-mail" href="mailto:ask@bwagen.com"><i class="fa fa-envelope-o"
                                    aria-hidden="true"></i> ask@bwagen.com</a>
                        </div>
                    </div>
                </aside>

                <div class="col-md-9">
                    <div class="faq-toolbar">
                        <span class="faq-count" id="faqCount">Showing 7 of 7 answers</span>
                        <div class="faq-tools">
                            <button type="button" id="faqExpand"><i class="fa fa-plus-square-o" aria-hidden="true"></i>
                                Expand all</button>
                            <button type="button" id="faqCollapse"><i class="fa fa-minus-square-o"
                                    aria-hidden="true"></i> Collapse all</button>
                        </div>
                    </div>

                    <section class="faq-group" data-cat="buying" id="cat-buying">
                        <header class="faq-group-head">
                            <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                            <h2>Buying &amp; Inventory</h2>
                            <span class="faq-group-line"></span>
                        </header>

                        <div class="faq-item open" id="faq1" data-cat="buying">
                            <button type="button" class="faq-q" aria-expanded="true" aria-controls="faq1-a">
                                <span class="faq-num">01</span>
                                <span class="faq-q-text">How do I purchase a vehicle from Bwagen?</span>
                                <span class="faq-chev"><i class="fa fa-chevron-down" aria-hidden="true"></i></span>
                            </button>
                            <div class="faq-a" id="faq1-a" role="region">
                                <div class="faq-a-in">
                                    <ul>
                                        <li><strong>Browse Inventory:</strong> Explore our extensive range of vehicles.</li>
                                        <li><strong>Select Vehicle:</strong> Choose your desired car and proceed to checkout.</li>
                                        <li><strong>Payment:</strong> Complete the payment using our secure methods.</li>
                                        <li><strong>Shipping:</strong> We arrange the shipment to your specified port.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" id="faq2" data-cat="buying">
                            <button type="button" class="faq-q" aria-expanded="false" aria-controls="faq2-a">
                                <span class="faq-num">02</span>
                                <span class="faq-q-text">Are there any membership requirements to buy from Bwagen?</span>
                                <span class="faq-chev"><i class="fa fa-chevron-down" aria-hidden="true"></i></span>
                            </button>
                            <div class="faq-a" id="faq2-a" role="region">
                                <div class="faq-a-in">
                                    <p>No specific criteria are required. Both individual buyers and automobile dealers can
                                        register and purchase vehicles. However, individual buyers should verify their
                                        country's import regulations before purchasing.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" id="faq3" data-cat="buying">
                            <button type="button" class="faq-q" aria-expanded="false" aria-controls="faq3-a">
                                <span class="faq-num">03</span>
                                <span class="faq-q-text">How many used cars are available in your inventory?</span>
                                <span class="faq-chev"><i class="fa fa-chevron-down" aria-hidden="true"></i></span>
                            </button>
                            <div class="faq-a" id="faq3-a" role="region">
                                <div class="faq-a-in">
                                    <p>Bwagen typically has a vast selection of vehicles in our regular inventory.
                                        Additionally, we provide access to numerous cars available at various online
                                        auctions.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="faq-group" data-cat="payment" id="cat-payment">
                        <header class="faq-group-head">
                            <i class="fa fa-credit-card" aria-hidden="true"></i>
                            <h2>Payment</h2>
                            <span class="faq-group-line"></span>
                        </header>

                        <div class="faq-item" id="faq4" data-cat="payment">
                            <button type="button" class="faq-q" aria-expanded="false" aria-controls="faq4-a">
                                <span class="faq-num">04</span>
                                <span class="faq-q-text">What payment methods do you accept?</span>
                                <span class="faq-chev"><i class="fa fa-chevron-down" aria-hidden="true"></i></span>
                            </button>
                            <div class="faq-a" id="faq4-a" role="region">
                                <div class="faq-a-in">
                                    <p>We offer several payment options for your convenience:</p>
                                    <div class="faq-pay">
                                        <span><i class="fa fa-university" aria-hidden="true"></i> Bank Transfer</span>
                                        <span><i class="fa fa-credit-card" aria-hidden="true"></i> Visa / Mastercard / Amex</span>
                                        <span><i class="fa fa-paypal" aria-hidden="true"></i> PayPal</span>
                                    </div>
                                    <ul>
                                        <li><strong>Bank Transfer:</strong> Secure telegraphic transfers.</li>
                                        <li><strong>Credit/Debit Cards:</strong> We accept major cards, including Visa,
                                            Mastercard, and American Express.</li>
                                        <li><strong>PayPal:</strong> Fast and secure transactions.</li>
                                    </ul>
                                    <p class="faq-note">Please note that handling fees may apply depending on the chosen
                                        payment method.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="faq-group" data-cat="shipping" id="cat-shipping">
                        <header class="faq-group-head">
                            <i class="fa fa-ship" aria-hidden="true"></i>
                            <h2>Shipping &amp; Tracking</h2>
                            <span class="faq-group-line"></span>
                        </header>

                        <div class="faq-item" id="faq5" data-cat="shipping">
                            <button type="button" class="faq-q" aria-expanded="false" aria-controls="faq5-a">
                                <span class="faq-num">05</span>
                                <span class="faq-q-text">How can I track my shipment?</span>
                                <span class="faq-chev"><i class="fa fa-chevron-down" aria-hidden="true"></i></span>
                            </button>
                            <div class="faq-a" id="faq5-a" role="region">
                                <div class="faq-a-in">
                                    <p>After your vehicle is shipped, you can track its status through your Bwagen account.
                                        We'll provide updates on the shipment's progress until it reaches your designated
                                        port.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="faq-group" data-cat="support" id="cat-support">
                        <header class="faq-group-head">
                            <i class="fa fa-life-ring" aria-hidden="true"></i>
                            <h2>Account &amp; Support</h2>
                            <span class="faq-group-line"></span>
                        </header>

                        <div class="faq-item" id="faq6" data-cat="support">
                            <button type="button" class="faq-q" aria-expanded="false" aria-controls="faq6-a">
                                <span class="faq-num">06</span>
                                <span class="faq-q-text">What is the 'Save Search' feature?</span>
                                <span class="faq-chev"><i class="fa fa-chevron-down" aria-hidden="true"></i></span>
                            </button>
                            <div class="faq-a" id="faq6-a" role="region">
                                <div class="faq-a-in">
                                    <p>'Save Search' is a free email notification service that alerts you when vehicles
                                        matching your saved search criteria become available or when their prices drop. To
                                        use this feature:</p>
                                    <ul>
                                        <li>Search for cars using your preferred filters.</li>
                                        <li>Click the 'Save Search' button.</li>
                                    </ul>
                                    <p>You'll receive notifications about relevant vehicles.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" id="faq7" data-cat="support">
                            <button type="button" class="faq-q" aria-expanded="false" aria-controls="faq7-a">
                                <span class="faq-num">07</span>
                                <span class="faq-q-text">How can I contact Bwagen for support?</span>
                                <span class="faq-chev"><i class="fa fa-chevron-down" aria-hidden="true"></i></span>
                            </button>
                            <div class="faq-a" id="faq7-a" role="region">
                                <div class="faq-a-in">
                                    <p>For any inquiries or assistance:</p>
                                    <ul>
                                        <li><strong>Email:</strong> <a
                                                href="mailto:support@bwagen.com">support@bwagen.com</a></li>
                                        <li><strong>Phone:</strong> +81-3-1234-5678</li>
                                        <li><strong>Live Chat:</strong> Available on our website during business hours.</li>
                                    </ul>
                                    <p>Our customer support team is ready to assist you with any questions or concerns.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <div class="faq-empty" id="faqEmpty" hidden>
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <h3>No answers match “<span id="faqEmptyTerm"></span>”</h3>
                        <p>Try a different keyword, or ask us directly — we reply within 24 hours.</p>
                        <button type="button" id="faqReset" class="KI-btn">Reset filters</button>
                    </div>
                </div>
            </div>
        </div>

        <section class="faq-contact">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="faq-contact-info">
                            <span class="faq-kicker"><i class="fa fa-envelope-o" aria-hidden="true"></i> Contact</span>
                            <h2>Get In Touch With Us</h2>
                            <p>Fill out the form if you have any questions. We'll get back to you within 24 hours.</p>
                            <ul class="faq-contact-rows">
                                <li><i class="fa fa-envelope-o" aria-hidden="true"></i>
                                    <div><strong>Email</strong><a href="mailto:ask@bwagen.com">ask@bwagen.com</a></div>
                                </li>
                                <li><i class="fa fa-whatsapp" aria-hidden="true"></i>
                                    <div><strong>Call / WhatsApp</strong><a href="tel:+923408376090">+92 3408-376090</a>
                                    </div>
                                </li>
                                <li><i class="fa fa-clock-o" aria-hidden="true"></i>
                                    <div><strong>Response time</strong><span>Under 24 hours, Mon–Sat</span></div>
                                </li>
                            </ul>
                            <img src="{{ asset('web/img/banner-vertical.jpg') }}" class="faq-banner"
                                alt="Bwagen vehicle import banner">
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="faq-form-card">
                            <form id="requestForm" novalidate>
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="faq-label" for="faqName">Name *</label>
                                        <input id="faqName" name="name" type="text" placeholder="Your full name"
                                            maxlength="40" class="form-control-KI" />
                                        <b></b>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="faq-label" for="faqEmail">Email *</label>
                                        <input id="faqEmail" name="email" type="email" placeholder="you@example.com"
                                            maxlength="40" class="form-control-KI" />
                                        <b></b>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="faq-label" for="phone">Phone *</label>
                                        <input id="phone" type="tel" name="phone" maxlength="25" placeholder="Enter your contact number"
                                            class="form-control-KI" style="padding-left: 67px !important;">
                                        <b></b>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="faq-label" for="MainContent_ddlMake">Make</label>
                                        <select name="make" id="MainContent_ddlMake" class="form-control-KI">
                                            <option value="">Make</option>
                                            @foreach (makesList() as $make)
                                                <option value="{{ $make->name }}">
                                                    {{ strtoupper($make->name) . ' (' . number_format($make->stocks_count) . ')' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <b></b>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="faq-label" for="MainContent_ddlModel">Model</label>
                                        <select name="model" id="MainContent_ddlModel" class="form-control-KI">
                                            <option value="">Model</option>
                                            @foreach (modelList() as $model)
                                                <option value="{{ $model->name }}">
                                                    {{ strtoupper($model->name) . ' (' . number_format($model->stocks_count) . ')' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <b></b>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="faq-label" for="MainContent_ddlPackage">Package</label>
                                        <select name="package" id="MainContent_ddlPackage" class="form-control-KI">
                                            <option value="">Package</option>
                                            @foreach (packageList() as $package)
                                                <option value="{{ $package->name }}">
                                                    {{ strtoupper($package->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <b></b>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="faq-label" for="faqMessage">Message *</label>
                                        <textarea id="faqMessage" name="message" rows="3" maxlength="500"
                                            placeholder="Tell us what you need help with…"
                                            class="form-control-KI"></textarea>
                                        <b></b>
                                    </div>
                                    <div class="col-md-12 faq-captcha">
                                        {!! NoCaptcha::renderJs() !!}
                                        {!! NoCaptcha::display() !!}
                                    </div>
                                    <div class="col-md-12 faq-submit-row">
                                        <input type="submit" value="Submit" class="KI-btn" />
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="container faq-foot-note">
            <i class="fa fa-shield" aria-hidden="true"></i>
            <p>If you have further questions, please don't hesitate to reach out to our support team. We're here to
                ensure a seamless car-buying experience.</p>
        </div>
    </div>
@endsection

@push('page-scripts')
<script>
    (function () {
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var items = Array.prototype.slice.call(document.querySelectorAll('.faq-item'));
        var groups = Array.prototype.slice.call(document.querySelectorAll('.faq-group'));
        var countEl = document.getElementById('faqCount');
        var emptyEl = document.getElementById('faqEmpty');
        var emptyTerm = document.getElementById('faqEmptyTerm');
        var searchInput = document.getElementById('faqSearch');
        var clearBtn = document.getElementById('faqSearchClear');
        var catButtons = Array.prototype.slice.call(document.querySelectorAll('.faq-cat'));
        var state = { cat: 'all', q: '' };

        function setOpen(item, open) {
            var a = item.querySelector('.faq-a');
            var btn = item.querySelector('.faq-q');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            item.classList.toggle('open', open);
            if (reduce) {
                a.style.height = open ? 'auto' : '0px';
                return;
            }
            if (open) {
                a.style.height = a.scrollHeight + 'px';
                var done = function (e) {
                    if (e.target !== a || e.propertyName !== 'height') return;
                    a.style.height = 'auto';
                    a.removeEventListener('transitionend', done);
                };
                a.addEventListener('transitionend', done);
            } else {
                a.style.height = a.scrollHeight + 'px';
                void a.offsetHeight;
                a.style.height = '0px';
            }
        }

        items.forEach(function (item) {
            var a = item.querySelector('.faq-a');
            a.style.height = item.classList.contains('open') ? 'auto' : '0px';
            item.querySelector('.faq-q').addEventListener('click', function () {
                var isOpen = item.classList.contains('open');
                if (!isOpen) {
                    var group = item.closest('.faq-group');
                    Array.prototype.forEach.call(group.querySelectorAll('.faq-item.open'), function (other) {
                        if (other !== item) setOpen(other, false);
                    });
                }
                setOpen(item, !isOpen);
            });
        });

        function visibleItems() {
            return items.filter(function (it) { return !it.hidden; });
        }

        function apply() {
            var shown = 0;
            groups.forEach(function (g) {
                var gShown = 0;
                Array.prototype.forEach.call(g.querySelectorAll('.faq-item'), function (it) {
                    var okCat = state.cat === 'all' || it.getAttribute('data-cat') === state.cat;
                    var okQ = !state.q || it.textContent.toLowerCase().indexOf(state.q) > -1;
                    var vis = okCat && okQ;
                    it.hidden = !vis;
                    if (vis) { gShown++; shown++; }
                });
                g.hidden = gShown === 0;
            });
            countEl.textContent = 'Showing ' + shown + ' of ' + items.length + ' answers';
            emptyEl.hidden = shown !== 0;
            emptyTerm.textContent = state.q || 'this category';
            clearBtn.style.display = state.q ? 'flex' : 'none';
        }

        searchInput.addEventListener('input', function () {
            state.q = searchInput.value.trim().toLowerCase();
            apply();
        });

        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            state.q = '';
            apply();
            searchInput.focus();
        });

        catButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                catButtons.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                state.cat = btn.getAttribute('data-cat');
                apply();
            });
        });

        document.getElementById('faqExpand').addEventListener('click', function () {
            visibleItems().forEach(function (it) { setOpen(it, true); });
        });

        document.getElementById('faqCollapse').addEventListener('click', function () {
            visibleItems().forEach(function (it) { setOpen(it, false); });
        });

        document.getElementById('faqReset').addEventListener('click', function () {
            searchInput.value = '';
            state.q = '';
            state.cat = 'all';
            catButtons.forEach(function (b) {
                b.classList.toggle('active', b.getAttribute('data-cat') === 'all');
            });
            apply();
        });

        if (location.hash) {
            var target = document.getElementById(location.hash.slice(1));
            if (target && target.classList.contains('faq-item')) {
                setOpen(target, true);
                setTimeout(function () { target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth' }); }, 60);
            }
        }

        apply();
    })();
</script>

<script>
    // Error slot: the <b> after the field; for the intlTelInput-wrapped phone, the <b> after the wrapper
    function errorSlot(element) {
        var $el = $(element);
        var $b = $el.nextAll("b").first();
        if (!$b.length && $el.parent().is(".iti")) {
            $b = $el.parent().nextAll("b").first();
        }
        return $b;
    }

    $(document).ready(function () {
        const form = document.getElementById('requestForm');
        const submitButton = form.querySelector('input[type="submit"]');
        const input = document.querySelector('#phone');

        const iti = window.intlTelInput(input, {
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

        function finishSubmission() {
            $('#processing-spinner').hide();
            submitButton.disabled = false;
            submitButton.removeAttribute('aria-busy');
        }

        $.validator.addMethod('validPhone', function (value) {
            const fullNumber = iti.getNumber() || value;
            return phoneDigits(fullNumber).length >= 6 && iti.isValidNumber();
        }, 'Please enter a valid phone number.');

        $(form).validate({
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
                make: {
                    maxlength: 70
                },
                model: {
                    maxlength: 70
                },
                package: {
                    maxlength: 70
                },
                message: {
                    required: true,
                    maxlength: 500
                }
            },
            messages: {
                name: {
                    required: 'Please enter your name',
                    maxlength: 'Name cannot exceed 40 characters'
                },
                email: {
                    required: 'Please enter your email',
                    email: 'Please enter a valid email address',
                    maxlength: 'Email cannot exceed 40 characters'
                },
                phone: {
                    required: 'Please enter your phone number',
                    validPhone: 'Please enter a valid phone number'
                },
                message: {
                    required: 'Please enter your message',
                    maxlength: 'Message cannot exceed 500 characters'
                }
            },
            errorPlacement: function (error, element) {
                $(element).css('border', '2px solid #e31e25');
                errorSlot(element).addClass('field-error').html(error);
                document.querySelector('#phone').style.setProperty('padding-left', '67px', 'important');
            },
            success: function (label, element) {
                $(element).css('border', '');
                errorSlot(element).removeClass('field-error').empty();
            },
            submitHandler: function () {
                const formData = new FormData(form);
                formData.set('phone', iti.getNumber());

                submitButton.disabled = true;
                submitButton.setAttribute('aria-busy', 'true');
                $('#processing-spinner').show();

                axios.post('{{ url('submit_requests') }}', formData)
                    .then(function (response) {
                        const result = response.data;
                        $('#processing-spinner').hide();

                        if (result.success) {
                            successSweetAlert(result.message);
                            resetCaptcha();
                            setTimeout(function () {
                                window.location.href = '{{ url('thankyou') }}';
                            }, 1000);
                            return;
                        }

                        finishSubmission();
                        resetCaptcha();
                        if (result.errors && result.errors['g-recaptcha-response']) {
                            WrongSweetAlert('Verification failed. Please complete the CAPTCHA again.');
                        } else {
                            somethingWentWrongSweetAlert(result.message || 'Please try again.');
                        }
                    })
                    .catch(function (error) {
                        const errors = error.response && error.response.data && error.response.data.errors;
                        finishSubmission();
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