@php
    $recCurrency = 'USD';
@endphp

<section class="rec-section" id="rec-widget">
    <div class="rec-head">
        <div>
            <p class="rec-eyebrow"><i class="fa fa-star" aria-hidden="true"></i> Smart match</p>
            <h2>Vehicles recommended for you</h2>
            <p class="rec-sub">Tell us your budget and preferences and we will rank the stock that fits best.</p>
        </div>
    </div>

    <form class="rec-form" id="rec-form" onsubmit="return false;">
        <div class="rec-field">
            <label for="rec-budget">Budget ({{ $recCurrency }}) <span class="rec-req">*</span></label>
            <input type="number" class="rec-input" id="rec-budget" placeholder="e.g. 20000">
        </div>
        <div class="rec-field">
            <label for="rec-make">Preferred make</label>
            <input type="text" class="rec-input" id="rec-make" placeholder="e.g. Toyota">
        </div>
        <div class="rec-field">
            <label for="rec-model">Preferred model</label>
            <input type="text" class="rec-input" id="rec-model" placeholder="e.g. Corolla">
        </div>
        <div class="rec-field rec-field-btn">
            <label>&nbsp;</label>
            <button type="button" class="rec-btn" id="rec-find">
                <i class="fa fa-search" aria-hidden="true"></i> Find matches
            </button>
        </div>
    </form>

    <p class="rec-error" id="rec-error" style="display:none;"></p>
    <p class="rec-loading" id="rec-loading" style="display:none;">
        <i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Finding the best matches...
    </p>

    <div class="rec-list" id="rec-list"></div>
</section>

<style>
    .rec-section {
        margin: 44px 0;
        font-family: 'Barlow', 'Open Sans', sans-serif;
    }
    .rec-head { margin-bottom: 18px; }
    .rec-eyebrow {
        margin: 0 0 4px;
        color: var(--bw-red, #e31e25);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.4px;
        text-transform: uppercase;
    }
    .rec-head h2 {
        margin: 0 0 4px;
        font-size: 26px;
        font-weight: 800;
        color: #0d2b45;
        letter-spacing: .3px;
    }
    .rec-sub { margin: 0; font-size: 14px; color: #5d7287; }
    .rec-form {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        padding: 18px;
        border: 1px solid #dbe3ec;
        border-radius: 12px;
        background: #f5f9fd;
    }
    .rec-field { flex: 1 1 160px; min-width: 0; }
    .rec-field-btn { flex: 1 1 180px; }
    .rec-field label {
        display: block;
        margin: 0 0 6px;
        font-size: 13px;
        font-weight: 600;
        color: #21384d;
    }
    .rec-req { color: var(--bw-red, #e31e25); }
    .rec-input {
        width: 100%;
        height: 44px;
        padding: 0 12px;
        border: 1px solid #c6d2de;
        border-radius: 9px;
        background: #fff;
        color: #14283a;
        font-size: 15px;
        font-family: inherit;
    }
    .rec-input:focus {
        border-color: var(--bw-red, #e31e25);
        outline: none;
        box-shadow: 0 0 0 3px rgba(227, 30, 37, .18);
    }
    .rec-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        min-height: 44px;
        padding: 10px 18px;
        border: 0;
        border-radius: 9px;
        background: #0d2b45;
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: filter .2s ease;
    }
    .rec-btn:hover { filter: brightness(1.15); }
    .rec-btn:disabled { opacity: .65; cursor: wait; }
    .rec-error { margin: 12px 0 0; color: #d51c2e; font-size: 13px; font-weight: 600; }
    .rec-loading { margin: 16px 0 0; color: #46607a; font-size: 14px; }
    .rec-list { margin-top: 16px; display: grid; gap: 12px; }
    .rec-item {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 16px;
        padding: 14px 16px;
        border: 1px solid #dbe3ec;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 6px 18px rgba(7, 27, 43, .06);
    }
    .rec-item:first-child { border-color: #e31e25; }
    .rec-thumb {
        width: 108px;
        height: 76px;
        flex: 0 0 108px;
        border-radius: 9px;
        object-fit: cover;
        background: #eef3f8;
    }
    .rec-body { flex: 1 1 220px; min-width: 0; }
    .rec-title {
        margin: 0 0 3px;
        font-size: 16px;
        font-weight: 700;
        color: #0d2b45;
    }
    .rec-meta { margin: 0 0 5px; font-size: 13px; color: #5d7287; }
    .rec-reasons { margin: 0; font-size: 12.5px; color: #6b7f92; }
    .rec-side { text-align: right; }
    .rec-score {
        display: inline-block;
        margin-bottom: 6px;
        padding: 3px 10px;
        border-radius: 999px;
        background: #eaf3fb;
        color: #0d5a8f;
        font-size: 12px;
        font-weight: 700;
    }
    .rec-price { display: block; font-size: 16px; font-weight: 800; color: #0d2b45; }
    .rec-link {
        display: inline-block;
        margin-top: 8px;
        color: var(--bw-red, #e31e25);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }
    .rec-empty {
        margin: 16px 0 0;
        padding: 18px;
        border: 1px dashed #c6d2de;
        border-radius: 12px;
        text-align: center;
        color: #5d7287;
        font-size: 14px;
    }
    @media (max-width: 560px) {
        .rec-thumb { width: 100%; height: 150px; flex-basis: 100%; }
        .rec-side { text-align: left; }
    }
</style>

<script>
(function () {
    var REC_CURRENCY = @json($recCurrency);

    function initRecommendations() {
        var btn = document.getElementById('rec-find');
        if (!btn) return;

        btn.addEventListener('click', function () {
            var budget = parseFloat(document.getElementById('rec-budget').value);
            var make = document.getElementById('rec-make').value.trim();
            var model = document.getElementById('rec-model').value.trim();
            var errorBox = document.getElementById('rec-error');
            var loading = document.getElementById('rec-loading');
            var list = document.getElementById('rec-list');

            errorBox.style.display = 'none';

            if (!budget || budget <= 0) {
                errorBox.textContent = 'Please enter a valid budget.';
                errorBox.style.display = 'block';
                return;
            }

            var original = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Searching...';
            loading.style.display = 'block';
            list.innerHTML = '';

            var url = '/api/import-cost/recommend?budget=' + encodeURIComponent(budget);
            if (make) { url += '&make=' + encodeURIComponent(make); }
            if (model) { url += '&model=' + encodeURIComponent(model); }

            fetch(url, { headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.json(); })
                .then(function (json) {
                    if (!json.success || !json.data) {
                        throw new Error(json.message || 'Unable to load recommendations.');
                    }
                    render(json.data.recommendations || [], list);
                })
                .catch(function (err) {
                    errorBox.textContent = err.message || 'Failed to load recommendations.';
                    errorBox.style.display = 'block';
                })
                .finally(function () {
                    btn.disabled = false;
                    btn.innerHTML = original;
                    loading.style.display = 'none';
                });
        });
    }

    function esc(value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    function render(recs, list) {
        if (!recs.length) {
            list.innerHTML = '<div class="rec-empty"><i class="fa fa-info-circle"></i> No vehicles match your criteria yet. Try increasing your budget or removing a filter.</div>';
            return;
        }

        var html = '';
        recs.forEach(function (rec) {
            var v = rec.vehicle || {};
            var id = rec.stock && rec.stock.id ? rec.stock.id : '';
            var img = v.title_image ? '/uploads/stock/images/' + v.title_image : '';
            var reasons = (rec.reasons || []).slice(0, 3).join(' &middot; ');

            html += '<article class="rec-item">';
            if (img) {
                html += '<img class="rec-thumb" src="' + esc(img) + '" alt="' + esc((v.make || '') + ' ' + (v.model || '')) + '" loading="lazy">';
            }
            html += '<div class="rec-body">';
            html += '<h3 class="rec-title">' + esc(v.make || 'Unknown') + ' ' + esc(v.model || '') + (v.year ? ' <small>(' + esc(v.year) + ')</small>' : '') + '</h3>';
            html += '<p class="rec-meta">Match score ' + esc(rec.score) + ' / ' + esc(rec.max_score) + '</p>';
            if (reasons) {
                html += '<p class="rec-reasons">' + reasons + '</p>';
            }
            html += '</div>';
            html += '<div class="rec-side">';
            html += '<span class="rec-price">' + esc(REC_CURRENCY + ' ' + Number(v.price || 0).toLocaleString()) + '</span>';
            if (id) {
                html += '<a class="rec-link" href="/details/' + encodeURIComponent(id) + '">View details <i class="fa fa-arrow-right"></i></a>';
            }
            html += '</div>';
            html += '</article>';
        });

        list.innerHTML = html;
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initRecommendations);
    } else {
        initRecommendations();
    }
})();
</script>
