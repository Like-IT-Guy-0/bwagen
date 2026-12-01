@php
    $iceCountries = config('global.countries', []);
    $icePorts = config('ports', []);
    $iceCurrency = 'USD';
    $iceBaseCurrency = strtoupper((string) config('global.amount_currency', 'USD'));
    $iceUsdRate = getUsdExchangeRate();
    $icePriceUsd = convertPriceToUsd($data->price);
    $iceMakeName = $data->make->name ?? '';
    $iceModelName = $data->model->name ?? '';
    $iceFuel = $data->ffuel->value ?? '';
    $iceTransmission = $data->ftransmission->value ?? '';
    $iceYear = (int) ($data->manufacture_year ?: ($data->registration_year ?: 0));
@endphp

<div class="ice-card" id="ice-widget">
    <div class="ice-card-head">
        <i class="fa fa-calculator" aria-hidden="true"></i>
        <div>
            <h3>Import Cost Estimate</h3>
            <p>Estimate the landed cost to your destination port for {{ $iceMakeName }} {{ $iceModelName }}{{ $iceYear ? ' (' . $iceYear . ')' : '' }}.</p>
        </div>
    </div>

    <form class="ice-form" id="ice-form" onsubmit="return false;">
        <div class="ice-field">
            <label for="ice-price">Vehicle price ({{ $iceCurrency }})</label>
            <input type="number" class="ice-input" id="ice-price" name="vehicle_price"
                value="{{ number_format($icePriceUsd, 2, '.', '') }}" readonly>
            @if ($iceBaseCurrency !== 'USD')
                <small style="display:block;margin-top:5px;font-size:12px;color:#5d7287;">
                    Converted from {{ $iceBaseCurrency }} {{ number_format((float) $data->price) }} (1 USD &approx; {{ number_format($iceUsdRate, 2) }} {{ $iceBaseCurrency }})
                </small>
            @endif
        </div>

        <div class="ice-row">
            <div class="ice-field">
                <label for="ice-country">Destination country <span class="ice-req">*</span></label>
                <select class="ice-input" id="ice-country" name="destination_country">
                    <option value="">Select a country</option>
                    @foreach ($iceCountries as $country)
                        <option value="{{ $country }}">{{ $country }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ice-field">
                <label for="ice-port">Destination port <span class="ice-req">*</span></label>
                <select class="ice-input" id="ice-port" name="destination_port" disabled>
                    <option value="">Choose a country first</option>
                </select>
            </div>
        </div>

        <div class="ice-btn-row">
            <button type="button" class="ice-btn" id="ice-calc" disabled>
                <i class="fa fa-calculator" aria-hidden="true"></i> Calculate landed cost (AI)
            </button>
            <button type="button" class="ice-btn ice-btn-suggest" id="ice-suggest" disabled>
                <i class="fa fa-magic" aria-hidden="true"></i> Get port advice (AI)
            </button>
        </div>

        <p class="ice-suggest-result" id="ice-suggest-result" style="display:none;"></p>
        <p class="ice-error" id="ice-error" style="display:none;"></p>
    </form>

    <div class="ice-result" id="ice-result" style="display:none;"></div>
</div>

<style>
    .ice-card {
        margin: 30px 0;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 4px 6px rgba(15, 23, 42, .06), 0 12px 30px rgba(15, 23, 42, .08);
        overflow: hidden;
        font-family: 'Barlow', 'Open Sans', sans-serif;
        transition: box-shadow .2s ease;
        scroll-margin-top: 110px;
    }
    .ice-card:hover {
        box-shadow: 0 6px 12px rgba(15, 23, 42, .08), 0 16px 40px rgba(15, 23, 42, .10);
    }
    .ice-card-head {
        display: flex;
        gap: 14px;
        align-items: center;
        padding: 20px 24px;
        background: linear-gradient(135deg, #0d2b45 0%, #1a4a7a 50%, #2563eb 100%);
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .ice-card-head::after {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
    }
    .ice-card-head i {
        display: grid;
        place-items: center;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        border-radius: 12px;
        background: rgba(227, 30, 37, .22);
        font-size: 19px;
        color: #fff;
    }
    .ice-card-head h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        letter-spacing: .3px;
        color: #fff;
    }
    .ice-card-head p {
        margin: 2px 0 0;
        font-size: 13px;
        color: #c4d2df;
    }
    .ice-form { padding: 20px 22px 22px; }
    .ice-row { display: flex; gap: 14px; }
    .ice-row .ice-field { flex: 1 1 0; min-width: 0; }
    .ice-field { margin-bottom: 14px; }
    .ice-field label {
        display: block;
        margin: 0 0 6px;
        font-size: 13px;
        font-weight: 600;
        color: #21384d;
    }
    .ice-req { color: var(--bw-red, #e31e25); }
    .ice-input {
        width: 100%;
        height: 48px;
        padding: 0 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        background: #fff;
        color: #14283a;
        font-size: 15px;
        font-family: inherit;
        transition: border-color .2s ease, box-shadow .2s ease;
    }
    .ice-input:hover { border-color: #94a3b8; }
    .ice-input:focus {
        border-color: #2563eb;
        outline: none;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .18);
    }
    .ice-input[readonly] { background: #eef3f8; color: #46607a; }
    .ice-btn-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 4px;
    }
    .ice-btn-row .ice-btn { flex: 1 1 200px; }
    .ice-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        min-height: 46px;
        padding: 10px 18px;
        border: 0;
        border-radius: 10px;
        background: linear-gradient(135deg, #e31e25, #c91a22);
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: .3px;
        cursor: pointer;
        transition: transform .15s ease, box-shadow .2s ease, filter .2s ease;
        box-shadow: 0 4px 12px rgba(227, 30, 37, .25);
    }
    .ice-btn:hover { filter: brightness(1.08); transform: translateY(-1px); box-shadow: 0 6px 16px rgba(227, 30, 37, .32); }
    .ice-btn:active { transform: translateY(0); }
    .ice-btn:disabled { opacity: .55; cursor: not-allowed; transform: none; box-shadow: none; }
    .ice-btn-suggest {
        background: #0d2b45;
        box-shadow: 0 4px 12px rgba(13, 43, 69, .18);
    }
    .ice-btn-suggest:hover { filter: brightness(1.15); box-shadow: 0 6px 16px rgba(13, 43, 69, .24); }
    .ice-suggest-result {
        margin: 10px 0 0;
        padding: 10px 12px;
        border-radius: 8px;
        background: #eaf3fb;
        border: 1px solid #cfe1f2;
        font-size: 13px;
        color: #0d5a8f;
        line-height: 1.5;
    }
    .ice-suggest-result i { margin-right: 4px; }
    .ice-error {
        margin: 10px 0 0;
        color: #d51c2e;
        font-size: 13px;
        font-weight: 600;
    }
    .ice-result {
        margin: 0 22px 22px;
        border: 1px solid #dbeafe;
        border-radius: 14px;
        background: linear-gradient(180deg, #f8fafc 0%, #eef6ff 100%);
        padding: 20px 22px;
        box-shadow: inset 0 1px 0 rgba(255,255,255,.6);
    }
    .ice-result h4 {
        margin: 0 0 12px;
        font-size: 15px;
        font-weight: 700;
        color: #0d2b45;
        text-transform: uppercase;
        letter-spacing: .6px;
    }
    .ice-line {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 6px 0;
        border-bottom: 1px dashed #d8e3ee;
        font-size: 14px;
        color: #33485c;
    }
    .ice-line:last-of-type { border-bottom: 0; }
    .ice-line span small { color: #7d8fa1; }
    .ice-total {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-top: 10px;
        padding-top: 12px;
        border-top: 2px solid #0d2b45;
        font-size: 16px;
        font-weight: 700;
        color: #0d2b45;
    }
    .ice-note {
        margin: 12px 0 0;
        font-size: 12px;
        line-height: 1.5;
        color: #7d6b2e;
        background: #fdf6e3;
        border: 1px solid #f1e3b5;
        border-radius: 8px;
        padding: 8px 10px;
    }
    @media (max-width: 620px) {
        .ice-row { flex-direction: column; gap: 0; }
    }
    @media print {
        body * { visibility: hidden; }
        #ice-widget, #ice-widget * { visibility: visible; }
        #ice-widget {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none;
            border: 1px solid #cbd5e1;
        }
        #ice-widget .ice-btn-row,
        #ice-widget .ice-print-btn { display: none !important; }
    }
</style>

<script>
(function () {
    var ICE_CURRENCY = @json($iceCurrency);
    var ICE_MAKE = @json($iceMakeName);
    var ICE_MODEL = @json($iceModelName);
    var ICE_MAKE_ID = @json($data->make_id);
    var ICE_MODEL_ID = @json($data->model_id);
    var ICE_YEAR = @json($iceYear);
    var ICE_FUEL = @json($iceFuel);
    var ICE_TRANSMISSION = @json($iceTransmission);
    var ICE_ORIGIN = @json($data->fcountry->value ?? '');
    var ICE_PORTS = @json($icePorts);
    var ESTIMATE_URL = @json(url('/api/import-cost/estimate'));
    var SUGGEST_URL = @json(url('/api/import-cost/suggest-destination'));

    function escapeHtml(value) {
        var node = document.createElement('div');
        node.textContent = String(value == null ? '' : value);
        return node.innerHTML;
    }

    function parseJsonResponse(r) {
        return r.text().then(function (raw) {
            var json = null;
            try { json = raw ? JSON.parse(raw) : null; } catch (e) { json = null; }
            if (!r.ok || !json || !json.success || !json.data) {
                var errors = json && json.errors ? Object.keys(json.errors).map(function (field) {
                    return json.errors[field].join(' ');
                }).join(' ') : '';
                var fallbackMsg = r.status === 429
                    ? 'Too many requests. Please wait a moment and try again.'
                    : ((json && json.message) || ('Request failed (HTTP ' + r.status + ').'));
                throw new Error(errors || fallbackMsg);
            }
            return json.data;
        });
    }

    function initImportCost() {
        var calcBtn = document.getElementById('ice-calc');
        var suggestBtn = document.getElementById('ice-suggest');
        var countrySelect = document.getElementById('ice-country');
        var portSelect = document.getElementById('ice-port');
        var suggestBox = document.getElementById('ice-suggest-result');
        var errorBox = document.getElementById('ice-error');
        var resultBox = document.getElementById('ice-result');
        if (!calcBtn || !countrySelect || !portSelect) return;

        var calcController = null;
        var suggestController = null;
        var calcReqSeq = 0;
        var suggestReqSeq = 0;

        function setPortOptions(ports, selectedPort) {
            portSelect.innerHTML = '';
            if (!ports || !ports.length) {
                portSelect.disabled = true;
                var noPorts = document.createElement('option');
                noPorts.value = '';
                noPorts.textContent = countrySelect.value ? 'No port suggestions available' : 'Choose a country first';
                portSelect.appendChild(noPorts);
                calcBtn.disabled = true;
                return;
            }

            var placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Select a destination port';
            portSelect.appendChild(placeholder);

            ports.forEach(function (port) {
                var option = document.createElement('option');
                option.value = port;
                option.textContent = port;
                if (port === selectedPort) {
                    option.selected = true;
                }
                portSelect.appendChild(option);
            });
            portSelect.disabled = false;
            calcBtn.disabled = !portSelect.value;
        }

        function calculateLandedCost() {
            var price = parseFloat(document.getElementById('ice-price').value);
            var country = countrySelect.value.trim();
            var port = portSelect.value.trim();

            errorBox.style.display = 'none';

            if (!price || price <= 0) {
                errorBox.textContent = 'Please enter a valid vehicle price.';
                errorBox.style.display = 'block';
                return;
            }
            if (!country || !port) {
                errorBox.textContent = 'Please select a destination country and port.';
                errorBox.style.display = 'block';
                return;
            }

            if (calcController && typeof calcController.abort === 'function') {
                calcController.abort();
            }
            calcController = typeof AbortController !== 'undefined' ? new AbortController() : null;
            var seq = ++calcReqSeq;

            var original = calcBtn.innerHTML;
            calcBtn.disabled = true;
            calcBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Calculating...';

            var params = [
                'vehicle_price=' + encodeURIComponent(price),
                'destination_country=' + encodeURIComponent(country),
                'destination_port=' + encodeURIComponent(port)
            ];
            if (ICE_MAKE_ID) { params.push('make_id=' + encodeURIComponent(ICE_MAKE_ID)); }
            if (ICE_MODEL_ID) { params.push('model_id=' + encodeURIComponent(ICE_MODEL_ID)); }
            if (ICE_YEAR > 0) { params.push('year=' + encodeURIComponent(ICE_YEAR)); }
            if (ICE_FUEL) { params.push('fuel_type=' + encodeURIComponent(ICE_FUEL)); }
            if (ICE_TRANSMISSION) { params.push('transmission=' + encodeURIComponent(ICE_TRANSMISSION)); }
            if (ICE_ORIGIN) { params.push('origin_country=' + encodeURIComponent(ICE_ORIGIN)); }

            fetch(ESTIMATE_URL + '?' + params.join('&'), {
                headers: { 'Accept': 'application/json' },
                signal: calcController ? calcController.signal : undefined
            })
                .then(parseJsonResponse)
                .then(function (data) {
                    if (seq !== calcReqSeq) return;
                    render(data, resultBox);
                })
                .catch(function (err) {
                    if (err && err.name === 'AbortError') return;
                    if (seq !== calcReqSeq) return;
                    errorBox.textContent = err.message || 'Failed to calculate import cost.';
                    errorBox.style.display = 'block';
                    resultBox.style.display = 'none';
                })
                .finally(function () {
                    if (seq !== calcReqSeq) return;
                    calcBtn.disabled = !portSelect.value;
                    calcBtn.innerHTML = original;
                });
        }

        function requestAiPortAdvice() {
            var country = countrySelect.value.trim();
            if (!country) return;

            var port = portSelect.value.trim();
            var price = parseFloat(document.getElementById('ice-price').value) || 0;

            if (suggestController && typeof suggestController.abort === 'function') {
                suggestController.abort();
            }
            suggestController = typeof AbortController !== 'undefined' ? new AbortController() : null;
            var seq = ++suggestReqSeq;

            var original = suggestBtn.innerHTML;
            suggestBtn.disabled = true;
            suggestBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Getting AI advice...';

            var payload = {
                country: country,
                vehicle_price: price
            };
            if (port) { payload.port = port; }
            if (ICE_MAKE) { payload.vehicle_make = ICE_MAKE; }
            if (ICE_MODEL) { payload.vehicle_model = ICE_MODEL; }

            fetch(SUGGEST_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload),
                signal: suggestController ? suggestController.signal : undefined
            })
                .then(parseJsonResponse)
                .then(function (d) {
                    if (seq !== suggestReqSeq) return;

                    var currentPort = portSelect.value.trim();
                    var mergedPorts = d.port_suggestions || ICE_PORTS[country] || [];
                    if (mergedPorts.length) {
                        // Keep an already chosen port, but never auto-select the first one.
                        setPortOptions(mergedPorts, currentPort);
                    }

                    var msg = '';
                    if (!d.country_valid && country) {
                        msg += '<i class="fa fa-exclamation-triangle"></i> Country "' + escapeHtml(country) + '" not found. ';
                        msg += 'Suggested: <strong>' + escapeHtml(d.suggested_country) + '</strong>. ';
                    }
                    if (d.port_suggestions && d.port_suggestions.length > 0) {
                        msg += '<strong>Available ports:</strong> ' + d.port_suggestions.map(escapeHtml).join(', ') + '. ';
                    }
                    if (d.ai_suggestion) {
                        if (d.ai_suggestion.reason) {
                            msg += '<br><i class="fa fa-lightbulb-o"></i> ' + escapeHtml(d.ai_suggestion.reason);
                        }
                        if (d.ai_suggestion.estimated_costs) {
                            var ec = d.ai_suggestion.estimated_costs;
                            msg += '<br><strong>Typical rates:</strong> ';
                            msg += 'Freight ' + escapeHtml(ec.freight_pct != null ? ec.freight_pct : '?') + '%, ';
                            msg += 'Insurance ' + escapeHtml(ec.insurance_pct != null ? ec.insurance_pct : '?') + '%, ';
                            msg += 'Duty ' + escapeHtml(ec.duty_pct != null ? ec.duty_pct : '?') + '%, ';
                            msg += 'Tax ' + escapeHtml(ec.tax_pct != null ? ec.tax_pct : '?') + '%';
                        }
                        if (d.ai_suggestion.alternative_ports && d.ai_suggestion.alternative_ports.length > 0) {
                            msg += '<br><strong>Alternative ports:</strong> ' + d.ai_suggestion.alternative_ports.map(escapeHtml).join(', ');
                        }
                        if (d.ai_suggestion.additional_tips) {
                            msg += '<br><small><i class="fa fa-info-circle"></i> ' + escapeHtml(d.ai_suggestion.additional_tips) + '</small>';
                        }
                    }
                    if (!msg) {
                        msg = '<i class="fa fa-check"></i> ' + escapeHtml(d.message || 'Port suggestions updated.');
                    }

                    suggestBox.innerHTML = msg;
                    suggestBox.style.display = 'block';
                })
                .catch(function (err) {
                    if (err && err.name === 'AbortError') return;
                    if (seq !== suggestReqSeq) return;
                    suggestBox.innerHTML = '<i class="fa fa-exclamation-circle"></i> ' + escapeHtml(err.message || 'Failed to get AI port advice.');
                    suggestBox.style.display = 'block';
                })
                .finally(function () {
                    if (seq !== suggestReqSeq) return;
                    suggestBtn.disabled = !countrySelect.value;
                    suggestBtn.innerHTML = original;
                });
        }

        countrySelect.addEventListener('change', function () {
            var country = countrySelect.value.trim();
            errorBox.style.display = 'none';
            suggestBox.style.display = 'none';
            if (suggestController && typeof suggestController.abort === 'function') {
                suggestController.abort();
            }

            if (!country) {
                setPortOptions([], '');
                suggestBtn.disabled = true;
                resultBox.style.display = 'none';
                return;
            }

            suggestBtn.disabled = false;
            var offlinePorts = ICE_PORTS[country] || [];
            if (offlinePorts.length > 0) {
                // Show the ports but leave the placeholder selected until the user picks one.
                setPortOptions(offlinePorts, '');
                resultBox.style.display = 'none';
            } else {
                setPortOptions([], '');
                resultBox.style.display = 'none';
                requestAiPortAdvice();
            }
        });

        portSelect.addEventListener('change', function () {
            calcBtn.disabled = !portSelect.value;
            if (portSelect.value) {
                calculateLandedCost();
            }
        });

        calcBtn.addEventListener('click', calculateLandedCost);
        if (suggestBtn) {
            suggestBtn.addEventListener('click', requestAiPortAdvice);
        }
    }

    function render(data, box) {
        var c = data.cost_breakdown;
        var p = data.percentages;
        var rows = [
            { label: 'Vehicle price', value: c.vehicle_price, pct: p.vehicle_price_percent, color: '#0d2b45' },
            { label: 'Ocean freight', value: c.freight, pct: p.freight_percent, color: '#1d6fa5' },
            { label: 'Insurance', value: c.insurance, pct: p.insurance_percent, color: '#2e9e6b' },
            { label: 'Customs duty', value: c.customs_duty, pct: p.customs_duty_percent, color: '#c9891a' },
            { label: 'Port handling', value: c.port_handling, pct: p.port_handling_percent, color: '#7c5cbf' },
            { label: 'Applicable taxes', value: c.taxes, pct: p.taxes_percent, color: '#d51c2e' }
        ];

        var html = '';
        html += '<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">';
        html += '<h4 style="margin:0;">Cost breakdown</h4>';
        html += '<span style="font-size:12px;color:#7d8fa1;">Indicative estimate</span>';
        html += '</div>';

        // Visual bar chart
        html += '<div style="margin-bottom:14px;">';
        rows.forEach(function (row) {
            var pctNum = Math.max(0, Math.min(100, Number(row.pct) || 0));
            var width = Math.max(2, pctNum);
            html += '<div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;">';
            html += '<span style="flex:0 0 120px;font-size:13px;color:#33485c;font-weight:600;">' + escapeHtml(row.label) + '</span>';
            html += '<div style="flex:1;height:14px;background:#eef3f8;border-radius:7px;overflow:hidden;">';
            html += '<div style="width:' + width + '%;height:100%;background:' + escapeHtml(row.color) + ';border-radius:7px;transition:width .4s ease;"></div>';
            html += '</div>';
            html += '<span style="flex:0 0 46px;text-align:right;font-size:12px;color:#7d8fa1;font-weight:600;">' + escapeHtml(pctNum) + '%</span>';
            html += '</div>';
        });
        html += '</div>';

        // Detailed line items
        html += '<div style="border-top:1px dashed #d8e3ee;padding-top:8px;">';
        rows.forEach(function (row) {
            html += '<div class="ice-line"><span>' + escapeHtml(row.label) +
                ' <small>(' + escapeHtml(row.pct) + '% of total)</small></span><strong>' + escapeHtml(ICE_CURRENCY) + ' ' + escapeHtml(row.value) + '</strong></div>';
        });
        html += '</div>';

        html += '<div class="ice-total"><span>Total landed cost</span><span>' + escapeHtml(ICE_CURRENCY) + ' ' + escapeHtml(c.total_landed_cost) + '</span></div>';

        // Extra detail: cost share summary
        html += '<div style="margin-top:12px;padding:10px 12px;background:#eaf3fb;border:1px solid #cfe1f2;border-radius:8px;font-size:13px;color:#0d5a8f;">';
        html += '<strong>Summary:</strong> Additional costs (freight, insurance, duty, port handling, taxes) make up ';
        html += escapeHtml(p.total_additional_percent || 0) + '% of the total landed cost. ';
        html += 'Vehicle price is ' + escapeHtml(p.vehicle_price_percent) + '%.';
        html += '</div>';

        if (data.ai_rates && (data.ai_rates.reason || (data.ai_rates.tips && data.ai_rates.tips.length))) {
            html += '<div style="margin-top:12px;padding:10px 12px;background:#eaf3fb;border:1px solid #cfe1f2;border-radius:8px;font-size:13px;color:#0d5a8f;">';
            if (data.ai_rates.reason) {
                html += '<strong><i class="fa fa-lightbulb-o"></i> Rate note:</strong> ' + escapeHtml(data.ai_rates.reason) + '<br>';
            }
            if (data.ai_rates.tips && data.ai_rates.tips.length) {
                html += '<strong>Tips:</strong><ul style="margin:4px 0 0;padding-left:18px;">';
                data.ai_rates.tips.forEach(function (t) { html += '<li>' + escapeHtml(t) + '</li>'; });
                html += '</ul>';
            }
            html += '</div>';
        }
        html += '<p class="ice-note"><i class="fa fa-info-circle"></i> ' + escapeHtml(data.indicative_note) + '</p>';

        // Print button
        html += '<button type="button" class="ice-btn ice-btn-suggest ice-print-btn" style="margin-top:10px;min-height:36px;" onclick="window.print();"><i class="fa fa-print"></i> Print / Save estimate</button>';

        box.innerHTML = html;
        box.style.display = 'block';
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initImportCost);
    } else {
        initImportCost();
    }
})();
</script>
