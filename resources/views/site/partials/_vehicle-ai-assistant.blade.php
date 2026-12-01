@php
    $vaiVehicleName = trim(($data->make->name ?? '') . ' ' . ($data->model->name ?? '') . ($data->registration_year ? ' (' . $data->registration_year . ')' : ''));
@endphp

<div class="vai-card" id="vai-widget">
    <div class="vai-card-head">
        <i class="fa fa-comments" aria-hidden="true"></i>
        <div class="vai-head-text">
            <h3>Ask AI about this vehicle</h3>
            <p>Get instant answers about specs, condition checks, and import guidance{{ $vaiVehicleName !== '' ? ' for ' . $vaiVehicleName : '' }}.</p>
        </div>
        <button type="button" class="vai-clear" id="vai-clear" title="Clear conversation">
            <i class="fa fa-refresh" aria-hidden="true"></i> Clear
        </button>
    </div>
    <div class="vai-body">
        <div class="vai-chips" id="vai-chips" aria-label="Suggested questions">
            <button type="button" class="vai-chip" data-q="Summarize the key specs and features of this vehicle.">Summarize specs</button>
            <button type="button" class="vai-chip" data-q="What should I inspect or verify before importing this vehicle?">Pre-import checks</button>
            <button type="button" class="vai-chip" data-q="What are the typical import cost components for this car?">Import cost factors</button>
            <button type="button" class="vai-chip" data-q="Is this mileage and year a good balance for daily use?">Value &amp; mileage</button>
        </div>

        <div id="vai-chat" class="vai-chat" role="log" aria-live="polite"></div>

        <div class="vai-input-row">
            <input type="text" id="vai-input" maxlength="2000" placeholder="Ask anything about this vehicle..." aria-label="Ask a question about this vehicle" />
            <button type="button" id="vai-send" class="vai-btn">Send</button>
        </div>
        <p class="vai-footnote">AI-generated answers are for guidance only. Verify final specifications and local import regulations before purchase.</p>
    </div>
</div>

<style>
    .vai-card {
        margin: 30px 0;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 4px 6px rgba(15, 23, 42, .06), 0 12px 30px rgba(15, 23, 42, .08);
        overflow: hidden;
        font-family: 'Barlow', 'Open Sans', sans-serif;
        scroll-margin-top: 110px;
    }
    .vai-card-head {
        display: flex;
        gap: 14px;
        align-items: center;
        padding: 20px 24px;
        background: linear-gradient(135deg, #1E3A8A, #2563eb);
        color: #fff;
    }
    .vai-card-head > i {
        display: grid;
        place-items: center;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        border-radius: 12px;
        background: rgba(255, 255, 255, .16);
        font-size: 19px;
        color: #fff;
    }
    .vai-head-text { flex: 1 1 auto; min-width: 0; }
    .vai-card-head h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: #fff;
    }
    .vai-card-head p {
        margin: 2px 0 0;
        font-size: 13px;
        color: #dbeafe;
    }
    .vai-clear {
        flex: 0 0 auto;
        padding: 6px 12px;
        border: 1px solid rgba(255, 255, 255, .3);
        border-radius: 8px;
        background: rgba(255, 255, 255, .1);
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
    .vai-clear:hover { background: rgba(255, 255, 255, .2); }
    .vai-body { padding: 18px 22px; }
    .vai-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .vai-chip {
        padding: 6px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        background: #f8fafc;
        color: #1e3a8a;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }
    .vai-chip:hover { background: #eff6ff; border-color: #2563eb; }
    .vai-chip:disabled { opacity: .6; cursor: not-allowed; }
    .vai-chat {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px;
        height: 260px;
        overflow-y: auto;
        margin-bottom: 12px;
    }
    .vai-chat .vai-msg {
        margin-bottom: 8px;
        padding: 9px 13px;
        border-radius: 10px;
        max-width: 88%;
        white-space: pre-wrap;
        word-wrap: break-word;
        font-size: 14px;
        line-height: 1.5;
    }
    .vai-chat .vai-msg.user {
        background: #1E3A8A;
        color: #fff;
        margin-left: auto;
    }
    .vai-chat .vai-msg.ai {
        background: #fff;
        border: 1px solid #e2e8f0;
        color: #1e293b;
    }
    .vai-chat .vai-msg.error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }
    .vai-chat .vai-msg.typing {
        color: #64748b;
        font-style: italic;
    }
    .vai-input-row { display: flex; gap: 8px; }
    #vai-input {
        flex: 1 1 auto;
        min-width: 0;
        height: 44px;
        padding: 0 12px;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        color: #14283a;
    }
    #vai-input:focus {
        border-color: #2563eb;
        outline: none;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
    }
    .vai-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 10px 20px;
        border: 0;
        border-radius: 8px;
        background: linear-gradient(135deg, #e31e25, #c91a22);
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }
    .vai-btn:disabled { opacity: .65; cursor: wait; }
    .vai-footnote {
        font-size: 12px;
        color: #7d8fa1;
        margin: 8px 0 0;
    }
</style>

<script>
(function () {
    var ASK_URL = @json(route('details.ai.ask', ['id' => $data->id]));
    var CSRF = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    var GREETING = 'Hi! I can answer questions about this vehicle. Ask me anything — specs, pre-import checks, or pricing guidance.';
    var chat = document.getElementById('vai-chat');
    var input = document.getElementById('vai-input');
    var btn = document.getElementById('vai-send');
    var clearBtn = document.getElementById('vai-clear');
    var chips = [].slice.call(document.querySelectorAll('#vai-chips .vai-chip'));
    if (!chat || !input || !btn) return;

    var history = [];
    var isSending = false;

    function append(role, text) {
        var d = document.createElement('div');
        d.className = 'vai-msg ' + role;
        d.textContent = text;
        chat.appendChild(d);
        chat.scrollTop = chat.scrollHeight;
        return d;
    }

    function setBusy(busy) {
        isSending = busy;
        btn.disabled = busy;
        btn.textContent = busy ? '...' : 'Send';
        chips.forEach(function (c) { c.disabled = busy; });
    }

    function resetChat() {
        if (isSending) return;
        history = [];
        chat.innerHTML = '';
        append('ai', GREETING);
    }

    append('ai', GREETING);

    function send(overrideText) {
        if (isSending) return;
        var text = (typeof overrideText === 'string' ? overrideText : input.value).trim();
        if (!text) return;

        if (typeof overrideText !== 'string') {
            input.value = '';
        }
        append('user', text);
        var typingNode = append('ai typing', 'Thinking...');
        setBusy(true);

        fetch(ASK_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ message: text, history: history })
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
                return json.data.answer;
            });
        })
        .then(function (answer) {
            typingNode.remove();
            append('ai', answer);
            history.push({ role: 'user', content: text });
            history.push({ role: 'assistant', content: answer });
            if (history.length > 20) history = history.slice(-20);
        })
        .catch(function (err) {
            typingNode.remove();
            append('error', err.message || 'Unable to reach AI assistant right now.');
        })
        .finally(function () {
            setBusy(false);
            input.focus();
        });
    }

    btn.addEventListener('click', function () { send(); });
    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.isComposing && !isSending) {
            e.preventDefault();
            send();
        }
    });
    if (clearBtn) {
        clearBtn.addEventListener('click', resetChat);
    }
    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            var q = chip.getAttribute('data-q') || '';
            if (q) send(q);
        });
    });
})();
</script>
