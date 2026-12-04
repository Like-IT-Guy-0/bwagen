@php
    $saiGreeting = "Hi! I'm the Bwagen AI guide. I can help you find cars, understand import costs, or show you around the site. What would you like to do?";
    $saiChips = [
        'How do I find the right car?',
        'How is import cost calculated?',
        'How does buying work?',
        'How can I contact support?',
    ];
    // Canonical page => label map (config/ai_links.php filtered against the real public GET
    // routes). The same map drives the assistant's system prompt, so anything it is allowed to
    // link to is exactly what this widget is allowed to render as an anchor.
    $saiPagePaths = ai_page_lookup();
@endphp

<div class="sai-root" id="sai-root">
    <button type="button" class="sai-launcher" id="sai-launcher" aria-label="Open Bwagen AI site guide" aria-expanded="false" aria-controls="sai-panel">
        <i class="fa fa-comments" aria-hidden="true"></i>
        <span>Ask Bwagen AI</span>
    </button>

    <section class="sai-panel" id="sai-panel" role="dialog" aria-labelledby="sai-title" aria-hidden="true">
        <header class="sai-head">
            <span class="sai-head-icon" aria-hidden="true"><i class="fa fa-comments"></i></span>
            <div class="sai-head-text">
                <h3 id="sai-title">Bwagen AI Guide</h3>
                <p>Site help &amp; importing questions</p>
            </div>
            <button type="button" class="sai-head-btn" id="sai-expand" aria-label="Expand chat" aria-pressed="false">
                <i class="fa fa-expand" aria-hidden="true"></i>
            </button>
            <button type="button" class="sai-head-btn is-close" id="sai-close" aria-label="Close chat">
                <i class="fa fa-times" aria-hidden="true"></i>
            </button>
        </header>

        <div class="sai-chips" id="sai-chips" role="group" aria-label="Suggested questions">
            @foreach ($saiChips as $chip)
                <button type="button" class="sai-chip" data-q="{{ $chip }}">{{ $chip }}</button>
            @endforeach
        </div>

        <div class="sai-log" id="sai-log" role="log" aria-live="polite"></div>

        <div class="sai-compose">
            <div class="sai-input-row">
                <input type="text" id="sai-input" maxlength="2000" placeholder="Ask about the site or importing..." aria-label="Ask the Bwagen AI guide" />
                <button type="button" class="sai-send" id="sai-send" aria-label="Send message">
                    <i class="fa fa-paper-plane" aria-hidden="true"></i>
                </button>
            </div>
            <p class="sai-foot">AI answers are guidance only. Confirm prices, availability and local import rules before buying.</p>
        </div>
    </section>
</div>

<style>
    .sai-root { font-family: 'Barlow', 'Open Sans', sans-serif; }

    .sai-launcher {
        position: fixed;
        right: 20px;
        bottom: 22px;
        z-index: 1600;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 12px 18px;
        border: 0;
        border-radius: 999px;
        background: linear-gradient(135deg, #0d2b45, #2563eb);
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: .3px;
        cursor: pointer;
        box-shadow: 0 10px 26px rgba(13, 43, 69, .35);
        transition: transform .18s ease, box-shadow .2s ease, filter .2s ease, opacity .18s ease;
    }
    .sai-launcher:hover { transform: translateY(-2px); filter: brightness(1.08); box-shadow: 0 14px 32px rgba(13, 43, 69, .42); }
    .sai-launcher i { font-size: 16px; }
    /* The taller panel sits where the pill does, so the launcher fades out while chat is open. */
    .sai-root.is-open .sai-launcher { opacity: 0; transform: translateY(10px) scale(.95); pointer-events: none; }

    /* The panel is a strict flex column: header, chips, scrolling log, pinned compose.
       It sits above the launcher position (bottom: 24px) so the requested height fits
       inside the viewport without pushing the header off screen. */
    .sai-panel {
        position: fixed;
        right: 20px;
        bottom: 24px;
        z-index: 1601;
        display: flex;
        flex-direction: column;
        width: 420px;
        max-width: calc(100vw - 32px);
        height: min(720px, calc(100vh - 48px));
        border: 1px solid #d7e0ea;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 24px 60px rgba(7, 27, 43, .18), 0 4px 12px rgba(7, 27, 43, .08);
        overflow: hidden;
        opacity: 0;
        visibility: hidden;
        transform: translateY(14px) scale(.98);
        transform-origin: bottom right;
        transition: opacity .22s ease, transform .22s ease, visibility .22s, height .22s ease, width .22s ease;
    }
    .sai-panel.is-open { opacity: 1; visibility: visible; transform: none; }
    /* Expand affordance: same widget, more room, no new chrome. */
    .sai-panel.is-max { width: min(560px, calc(100vw - 40px)); height: min(920px, calc(100vh - 32px)); }

    .sai-head {
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 12px 13px 15px;
        background: linear-gradient(135deg, #0d2b45, #2563eb);
        color: #fff;
    }
    .sai-head-icon {
        display: grid;
        place-items: center;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        border-radius: 12px;
        background: rgba(255, 255, 255, .18);
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .14);
        font-size: 17px;
    }
    .sai-head-text { flex: 1 1 auto; min-width: 0; }
    .sai-head-text h3 { margin: 0; font-size: 15.5px; font-weight: 700; line-height: 1.25; letter-spacing: .2px; color: #fff; }
    .sai-head-text p {
        margin: 2px 0 0;
        font-size: 11.5px;
        line-height: 1.3;
        color: #dbe7f7;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }
    /* 40px minimum hit area for both header controls. */
    .sai-head-btn {
        flex: 0 0 auto;
        width: 40px;
        height: 40px;
        border: 1px solid rgba(255, 255, 255, .28);
        border-radius: 11px;
        background: rgba(255, 255, 255, .12);
        color: #fff;
        font-size: 15px;
        cursor: pointer;
        transition: background .15s ease, transform .12s ease;
    }
    .sai-head-btn:hover { background: rgba(255, 255, 255, .26); }
    .sai-head-btn:active { transform: scale(.94); }

    /* Chips live outside the scroll area, so they stay visible and can never sit on top of
       a message: the log always begins below them. */
    .sai-chips {
        flex: 0 0 auto;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 12px 16px 4px;
    }
    .sai-chip {
        padding: 6px 11px;
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        background: #f4f7fb;
        color: #1e3a8a;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.25;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease, color .15s ease, transform .12s ease;
    }
    .sai-chip:hover:not(:disabled) { background: #e8f1ff; border-color: #2563eb; color: #1d4ed8; }
    .sai-chip:active:not(:disabled) { transform: scale(.97); }
    .sai-chip:disabled { opacity: .5; cursor: not-allowed; }

    .sai-log {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        overscroll-behavior: contain;
        /* Reserve the gutter so the first long answer cannot shift every line sideways. */
        scrollbar-gutter: stable;
        padding: 12px 16px 14px;
        background: #f7f9fc;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: #c6d2e0 transparent;
    }
    .sai-log::-webkit-scrollbar { width: 8px; }
    .sai-log::-webkit-scrollbar-track { background: transparent; }
    .sai-log::-webkit-scrollbar-thumb {
        background: #c6d2e0;
        border: 2px solid transparent;
        border-radius: 999px;
        background-clip: padding-box;
    }
    .sai-log::-webkit-scrollbar-thumb:hover { background: #a9bad0; background-clip: padding-box; }
    .sai-msg {
        max-width: 88%;
        margin: 0 0 10px;
        padding: 11px 14px;
        border-radius: 16px;
        font-size: 13.5px;
        line-height: 1.62;
        overflow-wrap: break-word;
    }
    .sai-msg:last-child { margin-bottom: 0; }
    .sai-msg.user {
        margin-left: auto;
        background: linear-gradient(135deg, #0d2b45, #17456f);
        color: #fff;
        border-bottom-right-radius: 6px;
        white-space: pre-wrap;
    }
    /* AI turns carry block content (paragraphs, lists, vehicle cards), so they use the full
       width of the log instead of a narrow right-aligned bubble. */
    .sai-msg.ai {
        width: 100%;
        max-width: 100%;
        background: #fff;
        border: 1px solid #e3e9f2;
        border-bottom-left-radius: 6px;
        color: #1e293b;
        box-shadow: 0 1px 2px rgba(15, 32, 51, .05);
    }
    .sai-msg.error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; white-space: pre-wrap; }
    /* The waiting state reads as a small pill rather than a full-width empty card. */
    .sai-msg.typing {
        width: -webkit-fit-content;
        width: fit-content;
        max-width: 88%;
        color: #5b6b7c;
        font-style: italic;
    }

    .sai-para { margin: 0 0 8px; }
    .sai-para:last-child { margin-bottom: 0; }
    .sai-para strong { color: #0f2f4d; font-weight: 700; }
    .sai-list { margin: 0 0 8px; padding-left: 18px; }
    .sai-list:last-child { margin-bottom: 0; }
    .sai-list li { margin: 0 0 4px; }
    .sai-list li:last-child { margin-bottom: 0; }
    .sai-list li::marker { color: #2563eb; font-weight: 700; }

    .sai-card {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        margin: 0 0 8px;
        padding: 10px 12px;
        border: 1px solid #e6edf6;
        border-left: 3px solid #2563eb;
        border-radius: 12px;
        background: #fbfdff;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .sai-card:hover { border-color: #cfdcf0; box-shadow: 0 2px 8px rgba(15, 32, 51, .07); }
    .sai-card:last-child { margin-bottom: 0; }
    .sai-card-main { flex: 1 1 auto; min-width: 0; }
    .sai-card-title { margin: 0; font-size: 13px; font-weight: 700; line-height: 1.35; color: #0f2f4d; }
    .sai-card-meta { margin: 3px 0 0; font-size: 11.5px; line-height: 1.4; color: #5b6b7c; }
    .sai-card-btn {
        flex: 0 0 auto;
        display: inline-block;
        padding: 7px 12px;
        border-radius: 9px;
        background: #0d2b45;
        color: #fff;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: .2px;
        text-decoration: none;
        white-space: nowrap;
        transition: background .15s ease, transform .12s ease;
    }
    .sai-card-btn:hover { background: #2563eb; color: #fff; }
    .sai-card-btn:active { transform: scale(.97); }

    .sai-link {
        display: inline-block;
        margin-left: 2px;
        padding: 2px 8px;
        border-radius: 7px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: background .15s ease, color .15s ease;
    }
    .sai-link:hover { background: #dbeafe; color: #1e40af; }

    .sai-meta {
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 10px 0 0;
        padding-top: 8px;
        border-top: 1px dashed #e6edf6;
        font-size: 11px;
        line-height: 1.4;
        color: #5b6b7c;
        word-break: break-word;
    }
    .sai-meta i { color: #2563eb; font-size: 11px; }
    .sai-meta.is-warn i { color: #b45309; }

    .sai-compose {
        flex: 0 0 auto;
        padding: 4px 16px 12px;
        border-top: 1px solid #eef2f7;
        background: #fff;
    }
    .sai-input-row { display: flex; gap: 8px; margin-top: 10px; }
    #sai-input {
        flex: 1 1 auto;
        min-width: 0;
        height: 44px;
        padding: 0 13px;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        font-size: 13.5px;
        font-family: inherit;
        color: #14283a;
        background: #fff;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    #sai-input::placeholder { color: #93a3b5; }
    #sai-input:focus { border-color: #2563eb; outline: none; box-shadow: 0 0 0 3px rgba(37, 99, 235, .16); }
    .sai-send {
        flex: 0 0 auto;
        width: 46px;
        height: 44px;
        border: 0;
        border-radius: 12px;
        background: linear-gradient(135deg, #e31e25, #c91a22);
        color: #fff;
        font-size: 15px;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(201, 26, 34, .26);
        transition: filter .15s ease, transform .12s ease, box-shadow .15s ease, opacity .15s ease;
    }
    .sai-send:hover:not(:disabled) { filter: brightness(1.07); box-shadow: 0 5px 14px rgba(201, 26, 34, .32); }
    .sai-send:active:not(:disabled) { transform: scale(.96); }
    .sai-send:disabled { opacity: .62; cursor: wait; box-shadow: none; }
    .sai-foot { margin: 8px 0 0; font-size: 11px; line-height: 1.45; color: #5b6b7c; }

    /* Keyboard focus stays visible on every control inside the widget. */
    .sai-root :focus-visible {
        outline: 2px solid #1d4ed8;
        outline-offset: 2px;
        border-radius: 10px;
    }
    #sai-input:focus-visible { outline: none; }

    /* Medium screens: scale the panel down rather than letting it eat the page. */
    @media (max-width: 900px) {
        .sai-panel {
            width: 380px;
            height: min(640px, calc(100vh - 40px));
        }
        .sai-panel.is-max { width: min(460px, calc(100vw - 32px)); height: min(760px, calc(100vh - 32px)); }
    }

    /* Phones: near-fullscreen sheet, horizontally scrollable chips, 16px input so Android/iOS
       do not zoom on focus. dvh keeps the sheet above the mobile browser URL bar. */
    @media (max-width: 480px) {
        .sai-launcher { right: 14px; bottom: 16px; padding: 11px 15px; font-size: 13px; }
        .sai-panel {
            right: 0;
            left: 0;
            bottom: 0;
            width: 100%;
            max-width: 100%;
            height: 92vh;
            height: calc(100dvh - 16px);
            border-radius: 18px 18px 0 0;
            transform-origin: bottom center;
            padding-bottom: env(safe-area-inset-bottom);
        }
        .sai-panel.is-max { width: 100%; height: calc(100dvh - 16px); }
        .sai-head { padding: 12px 10px 12px 14px; }
        .sai-chips {
            flex-wrap: nowrap;
            overflow-x: auto;
            padding: 11px 14px 4px;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
        }
        .sai-chips::-webkit-scrollbar { display: none; }
        .sai-chip { flex: 0 0 auto; }
        .sai-log { padding: 12px 14px 14px; }
        .sai-compose { padding: 4px 14px 12px; }
        #sai-input { font-size: 16px; }
        .sai-msg { max-width: 92%; }
    }

    @media (prefers-reduced-motion: reduce) {
        .sai-root *, .sai-root *::before, .sai-root *::after {
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
        }
    }
</style>

<script>
(function () {
    var ASK_URL = @json(route('site.ai.ask'));
    var CSRF = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    var GREETING = @json($saiGreeting);
    var PAGE_PATHS = @json($saiPagePaths);
    var STORAGE_KEY = 'bwagen_ai_guide_history_v1';
    var MAX_KEY = 'bwagen_ai_guide_max_v1';

    var root = document.getElementById('sai-root');
    var launcher = document.getElementById('sai-launcher');
    var panel = document.getElementById('sai-panel');
    var closeBtn = document.getElementById('sai-close');
    var expandBtn = document.getElementById('sai-expand');
    var log = document.getElementById('sai-log');
    var input = document.getElementById('sai-input');
    var sendBtn = document.getElementById('sai-send');
    var sendIcon = sendBtn ? sendBtn.querySelector('i') : null;
    var chips = [].slice.call(document.querySelectorAll('#sai-chips .sai-chip'));
    if (!root || !launcher || !panel || !log || !input || !sendBtn) return;

    function prefersReducedMotion() {
        return !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
    }

    // Pin the newest message. rAF (not smooth scrolling) keeps the follow reliable when an
    // answer arrives with cards that change the log height in the same paint, and honours
    // reduced-motion by jumping instantly.
    function scrollToBottom() {
        var jump = function () { log.scrollTop = log.scrollHeight; };
        jump();
        if (prefersReducedMotion()) { window.setTimeout(jump, 60); return; }
        window.requestAnimationFrame(jump);
        window.setTimeout(jump, 120);
    }

    var history = loadHistory();
    var isSending = false;
    // A stale request must never render into a newer conversation, so every send owns
    // a sequence number and an AbortController (same pattern as the cost estimator).
    var REQUEST_TIMEOUT = 50000;
    var controller = null;
    var reqSeq = 0;

    function loadHistory() {
        try {
            var raw = window.sessionStorage.getItem(STORAGE_KEY);
            var parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed.filter(function (m) {
                return m && (m.role === 'user' || m.role === 'assistant') && typeof m.content === 'string';
            }).slice(-20) : [];
        } catch (e) {
            return [];
        }
    }

    function saveHistory() {
        try {
            window.sessionStorage.setItem(STORAGE_KEY, JSON.stringify(history.slice(-20)));
        } catch (e) { /* storage may be unavailable */ }
    }

    function append(role, text, meta) {
        // History is stored with the provider role name ("assistant"), while fresh turns are
        // created as "ai". Both must take the markdown/card path, otherwise reloading the page
        // turns restored answers back into raw text with unstyled bubbles.
        var cls = role === 'assistant' ? 'ai' : role;
        var node = document.createElement('div');
        node.className = 'sai-msg ' + cls;
        if (cls === 'ai' || cls === 'ai typing') {
            renderAnswer(node, text);
            appendProvenance(node, meta);
        } else {
            node.textContent = text;
        }
        log.appendChild(node);
        scrollToBottom();
        return node;
    }

    // Small footer so it is obvious when an answer came from the open web rather than our
    // own stock. Source names are plain text: external hosts are never made clickable.
    function appendProvenance(node, meta) {
        if (!meta || typeof meta !== 'object') return;
        if (meta.source !== 'web' && meta.source !== 'web_unavailable') return;

        var line = document.createElement('p');
        line.className = 'sai-meta' + (meta.source === 'web_unavailable' ? ' is-warn' : '');

        var icon = document.createElement('i');
        icon.className = 'fa ' + (meta.source === 'web_unavailable' ? 'fa-exclamation-circle' : 'fa-globe');
        icon.setAttribute('aria-hidden', 'true');
        line.appendChild(icon);

        var domains = Array.isArray(meta.domains) ? meta.domains.filter(function (d) { return typeof d === 'string' && d; }).slice(0, 4) : [];
        var label = meta.source === 'web_unavailable'
            ? 'Not verified online'
            : (domains.length ? 'Checked online · ' + domains.join(', ') : 'Checked online');

        line.appendChild(document.createTextNode(label));
        node.appendChild(line);
    }

    // ---------------------------------------------------------------- rendering
    // Model replies arrive as minimal markdown. They are parsed into elements here and every
    // string goes through createTextNode, so no model output is ever treated as HTML.
    // Links are restricted to the site's own pages: the vehicle detail pattern plus the
    // ai_page_lookup() map injected above. Anything else the model invents stays plain text,
    // because the assistant cannot vouch for outside URLs.
    var DETAIL_RE = /^\/details\/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i;
    var MD_LINK = /\[([^\]\n]*)\]\(([^)\s]+)\)/;
    var MD_LINK_G = /\[([^\]\n]*)\]\(([^)\s]+)\)|\*\*([^*\n]+)\*\*|__([^_\n]+)__|https?:\/\/[^\s<>"')\]]+/g;
    // "click here" tells the user nothing and cannot be opened by name, so it is replaced by
    // the map's label for the page it points at.
    var GENERIC_LABEL = /^(?:click\s+here|here|link|this\s+link|url|website|page|more|read\s+more|view|visit|details|go)$/i;

    // path => {path, label} for the pages the assistant may link to, keyed lowercase. Built from
    // ai_page_lookup(), which only contains paths whose public GET route actually exists, so the
    // canonical spelling below is what the browser is given even if the model changes the case.
    var PAGES = {};
    Object.keys(PAGE_PATHS || {}).forEach(function (p) {
        var key = String(p).toLowerCase().replace(/\/+$/, '');
        PAGES[key === '' ? '/' : key] = {path: String(p), label: PAGE_PATHS[p]};
    });

    function pageEntry(path) {
        return PAGES[String(path).toLowerCase()] || null;
    }

    function pageLabel(path) {
        var entry = pageEntry(path);
        return entry ? entry.label : '';
    }

    // Allowed same-origin path for a link, or null when the model pointed somewhere else.
    // Absolute same-site URLs are reduced to their pathname (and a wrong-origin URL is rejected
    // before that), query and fragment are dropped, protocol-relative "//host" fails the origin
    // check, and anything not a vehicle page or a mapped site page stays plain text.
    function internalPath(raw) {
        if (!raw) return null;
        var value = String(raw).trim();
        if (!value) return null;

        // A root-relative reference still cannot escape the origin ("//evil.test/contact-us").
        if (value.charAt(0) === '/' && value.charAt(1) === '/') return null;

        try {
            var parsed = new URL(value, window.location.origin);
            if (parsed.origin !== window.location.origin) return null;

            var pathname = decodeURIComponent(parsed.pathname);
            if (pathname.charAt(0) !== '/' || /[\s\u0000-\u001f]/.test(pathname)) return null;

            // Trailing slashes are the same page ("/listings/" => "/listings"), except the root.
            var trimmed = pathname.replace(/\/+$/, '');
            var candidates = trimmed === '' ? [pathname, '/'] : [pathname, trimmed];

            for (var i = 0; i < candidates.length; i++) {
                var entry = pageEntry(candidates[i]);
                if (entry) return entry.path;
                if (DETAIL_RE.test(candidates[i])) return candidates[i];
            }

            return null;
        } catch (e) {
            return null;
        }
    }

    function linkLabel(href, label) {
        var text = (label || '').trim();
        // A generic word from the model is worse than the map's own label, which is what the
        // prompt was told to use ("Contact page", "Browse all cars", ...).
        if (text && text.length <= 22 && !GENERIC_LABEL.test(text)) return text;
        return pageLabel(href) || (DETAIL_RE.test(href) ? 'View details' : 'Browse all cars');
    }

    function makeLink(href, label, isCard) {
        var a = document.createElement('a');
        a.href = href;
        a.textContent = linkLabel(href, label) + ' →';
        a.className = isCard ? 'sai-card-btn' : 'sai-link';
        a.target = '_blank';
        a.rel = 'noopener noreferrer';
        return a;
    }

    // Inline pass: [label](url), **bold**, bare URLs. Everything else is literal text.
    function renderInline(line, host) {
        var re = new RegExp(MD_LINK_G.source, 'g');
        var last = 0;
        var m;
        while ((m = re.exec(line)) !== null) {
            if (m.index > last) host.appendChild(document.createTextNode(line.slice(last, m.index)));

            if (typeof m[1] === 'string') {
                var href = internalPath(m[2]);
                if (href) {
                    host.appendChild(makeLink(href, m[1], false));
                } else {
                    // Untrusted target: keep the words, drop the link.
                    host.appendChild(document.createTextNode((m[1] || '').trim() || m[2]));
                }
            } else if (typeof m[3] === 'string' || typeof m[4] === 'string') {
                var strong = document.createElement('strong');
                strong.textContent = (m[3] || m[4]).trim();
                host.appendChild(strong);
            } else {
                var bare = internalPath(m[0]);
                if (bare) {
                    host.appendChild(makeLink(bare, '', false));
                } else {
                    host.appendChild(document.createTextNode(m[0]));
                }
            }
            last = m.index + m[0].length;
        }
        if (last < line.length) host.appendChild(document.createTextNode(line.slice(last)));
        if (!host.childNodes.length && line) host.textContent = line;
    }

    // A vehicle bullet ("**2017 Nissan March** — USD 6,329 · 47,200 km — [View details](/details/id)")
    // becomes a compact card: title, secondary line, button. Returns null for anything else.
    function buildCard(content) {
        var link = MD_LINK.exec(content);
        if (!link) return null;
        var href = internalPath(link[2]);
        if (!href || !DETAIL_RE.test(href)) return null;

        var rest = content.replace(link[0], ' ');
        var title = '';
        var bold = /\*\*([^*\n]+)\*\*/.exec(rest);
        if (bold) {
            title = bold[1].trim();
            rest = rest.replace(bold[0], ' ');
        }

        var parts = rest.split(/(?:—|–|\s-\s)/).map(function (s) {
            return s.replace(/^[\s·•|,-]+|[\s·•|,-]+$/g, '').trim();
        }).filter(function (s) { return s !== ''; });

        if (!title && parts.length) {
            title = parts.shift();
        }
        if (!title) return null;

        var card = document.createElement('div');
        card.className = 'sai-card';
        var main = document.createElement('div');
        main.className = 'sai-card-main';
        var h = document.createElement('p');
        h.className = 'sai-card-title';
        h.textContent = title;
        main.appendChild(h);
        if (parts.length) {
            var meta = document.createElement('p');
            meta.className = 'sai-card-meta';
            meta.textContent = parts.join(' · ');
            main.appendChild(meta);
        }
        card.appendChild(main);
        card.appendChild(makeLink(href, link[1], true));
        return card;
    }

    function leadCap(text) {
        var first = text.charAt(0);
        if (first && first === first.toLowerCase() && first !== first.toUpperCase()) {
            return first.toUpperCase() + text.slice(1);
        }
        return text;
    }

    // Block pass: paragraphs, "- " bullets, "1. " steps and vehicle cards.
    function renderAnswer(host, text) {
        var lines = String(text === null || text === undefined ? '' : text).split('\n');
        var list = null;
        var para = [];
        var started = false;

        function flushPara() {
            if (!para.length) return;
            var joined = para.join(' ');
            if (!started) {
                started = true;
                joined = leadCap(joined);
            }
            var p = document.createElement('p');
            p.className = 'sai-para';
            renderInline(joined, p);
            host.appendChild(p);
            para = [];
        }

        function flushList() {
            if (list && list.childNodes.length) host.appendChild(list);
            list = null;
        }

        for (var i = 0; i < lines.length; i++) {
            var line = lines[i].replace(/\s+$/, '');
            if (line === '') { flushPara(); flushList(); continue; }

            var bullet = /^[-*•+]\s+(.*)$/.exec(line);
            if (bullet) {
                flushPara();
                var content = bullet[1].trim();
                var card = buildCard(content);
                if (card) { flushList(); host.appendChild(card); continue; }
                if (!list || list.tagName !== 'UL') { flushList(); list = document.createElement('ul'); list.className = 'sai-list'; }
                var li = document.createElement('li');
                renderInline(content, li);
                if (li.childNodes.length) list.appendChild(li);
                continue;
            }

            var step = /^\d{1,2}[.)]\s+(.*)$/.exec(line);
            if (step) {
                flushPara();
                if (!list || list.tagName !== 'OL') { flushList(); list = document.createElement('ol'); list.className = 'sai-list'; }
                var oli = document.createElement('li');
                renderInline(step[1], oli);
                if (oli.childNodes.length) list.appendChild(oli);
                continue;
            }

            flushList();
            para.push(line);
        }
        flushPara();
        flushList();

        if (!host.childNodes.length) host.textContent = String(text || '');
    }

    function renderAll() {
        log.innerHTML = '';
        if (!history.length) {
            append('ai', GREETING);
            return;
        }
        history.forEach(function (m) { append(m.role, m.content, m.meta); });
    }

    function setBusy(busy) {
        isSending = busy;
        sendBtn.disabled = busy;
        sendBtn.setAttribute('aria-busy', busy ? 'true' : 'false');
        if (sendIcon) {
            sendIcon.className = busy ? 'fa fa-spinner fa-pulse' : 'fa fa-paper-plane';
        }
        chips.forEach(function (c) { c.disabled = busy; });
    }

    // Expand/collapse keeps the same header, just more room; the choice survives reloads.
    function setExpanded(on, persist) {
        panel.classList.toggle('is-max', !!on);
        if (expandBtn) {
            expandBtn.setAttribute('aria-pressed', on ? 'true' : 'false');
            expandBtn.setAttribute('aria-label', on ? 'Shrink chat' : 'Expand chat');
            var icon = expandBtn.querySelector('i');
            if (icon) { icon.className = 'fa ' + (on ? 'fa-compress' : 'fa-expand'); }
        }
        if (persist) {
            try { window.localStorage.setItem(MAX_KEY, on ? '1' : '0'); } catch (e) { /* storage may be unavailable */ }
        }
        scrollToBottom();
    }

    function isExpanded() {
        return panel.classList.contains('is-max');
    }

    function openPanel() {
        panel.classList.add('is-open');
        panel.setAttribute('aria-hidden', 'false');
        root.classList.add('is-open');
        launcher.setAttribute('aria-expanded', 'true');
        scrollToBottom();
        window.setTimeout(function () { input.focus(); }, 180);
    }

    function closePanel() {
        panel.classList.remove('is-open');
        panel.setAttribute('aria-hidden', 'true');
        root.classList.remove('is-open');
        launcher.setAttribute('aria-expanded', 'false');
        if (expandBtn) { expandBtn.blur(); }
        launcher.focus({ preventScroll: true });
    }

    function togglePanel() {
        if (panel.classList.contains('is-open')) { closePanel(); } else { openPanel(); }
    }

    function send(overrideText) {
        if (isSending) return;
        var text = (typeof overrideText === 'string' ? overrideText : input.value).trim();
        if (!text) return;

        if (typeof overrideText !== 'string') {
            input.value = '';
        }

        append('user', text);
        history.push({ role: 'user', content: text });
        saveHistory();

        if (controller && typeof controller.abort === 'function') {
            controller.abort();
        }
        controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
        var seq = ++reqSeq;
        var timer = window.setTimeout(function () {
            if (controller) controller.abort();
        }, REQUEST_TIMEOUT);

        var typing = append('ai typing', 'Thinking...');
        setBusy(true);

        fetch(ASK_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                message: text,
                history: history.slice(0, -1),
                page: window.location.pathname
            }),
            signal: controller ? controller.signal : undefined
        })
        .then(function (r) {
            return r.text().then(function (raw) {
                var json = null;
                try { json = raw ? JSON.parse(raw) : null; } catch (e) { json = null; }
                if (!r.ok || !json || !json.success || !json.data || !json.data.answer) {
                    var msg = (json && json.message) ? json.message : ('Request failed (HTTP ' + r.status + ').');
                    if (r.status === 419) {
                        msg = 'Your session expired. Please refresh the page and try again.';
                    } else if (r.status === 429) {
                        msg = 'Too many questions in a short time. Please wait a moment and try again.';
                    }
                    throw new Error(msg);
                }
                return { answer: json.data.answer, meta: json.data.meta || null };
            });
        })
        .then(function (reply) {
            if (seq !== reqSeq) return;
            typing.remove();
            append('ai', reply.answer, reply.meta);
            history.push({ role: 'assistant', content: reply.answer, meta: reply.meta });
            if (history.length > 20) history = history.slice(-20);
            saveHistory();
        })
        .catch(function (err) {
            if (seq !== reqSeq) return;
            typing.remove();
            if (err && err.name === 'AbortError') {
                append('error', 'That took too long. Please try again.');
            } else {
                append('error', err.message || 'Unable to reach the AI guide right now.');
            }
        })
        .finally(function () {
            window.clearTimeout(timer);
            if (seq !== reqSeq) return;
            setBusy(false);
            if (panel.classList.contains('is-open')) { input.focus(); }
        });
    }

    launcher.addEventListener('click', togglePanel);
    if (closeBtn) { closeBtn.addEventListener('click', closePanel); }
    if (expandBtn) {
        expandBtn.addEventListener('click', function () { setExpanded(!isExpanded(), true); });
    }

    sendBtn.addEventListener('click', function () { send(); });
    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.isComposing && !isSending) {
            e.preventDefault();
            send();
        }
    });

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            if (isSending) return;
            var q = chip.getAttribute('data-q') || '';
            if (q) send(q);
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && panel.classList.contains('is-open')) {
            closePanel();
        }
    });

    renderAll();

    // Restore the preferred size before the first open so the panel never resizes on screen.
    var storedMax = null;
    try { storedMax = window.localStorage.getItem(MAX_KEY); } catch (e) { storedMax = null; }
    if (storedMax === '1' && window.matchMedia && window.matchMedia('(min-width: 481px)').matches) {
        setExpanded(true, false);
    }
})();
</script>
