<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title mb-0"><i class="fas fa-sliders-h mr-2"></i>Import rates configuration</h3>
    </div>
    <div class="card-body">
        <form id="rates-form">
            <div class="form-group">
                <label for="freight_rate">Freight rate (USD)</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">$</span>
                    </div>
                    <input type="number" step="0.01" min="0" class="form-control" id="freight_rate" name="freight_rate" value="500">
                </div>
            </div>

            <div class="form-group">
                <label for="insurance_rate">Insurance rate (%)</label>
                <div class="input-group">
                    <input type="number" step="0.01" min="0" class="form-control" id="insurance_rate" name="insurance_rate" value="1.5">
                    <div class="input-group-append">
                        <span class="input-group-text">%</span>
                    </div>
                </div>
                <small class="form-text text-muted">Percentage of the vehicle price, e.g. 1.5 = 1.5%.</small>
            </div>

            <div class="form-group">
                <label for="customs_duty_rate">Customs duty rate (%)</label>
                <div class="input-group">
                    <input type="number" step="0.01" min="0" max="100" class="form-control" id="customs_duty_rate" name="customs_duty_rate" value="25">
                    <div class="input-group-append">
                        <span class="input-group-text">%</span>
                    </div>
                </div>
                <small class="form-text text-muted">Percentage of the vehicle price, e.g. 25 = 25%.</small>
            </div>

            <div class="form-group">
                <label for="port_handling">Port handling (USD)</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">$</span>
                    </div>
                    <input type="number" step="0.01" min="0" class="form-control" id="port_handling" name="port_handling" value="200">
                </div>
            </div>

            <div class="form-group">
                <label for="tax_rate">Applicable tax rate (%)</label>
                <div class="input-group">
                    <input type="number" step="0.01" min="0" max="100" class="form-control" id="tax_rate" name="tax_rate" value="15">
                    <div class="input-group-append">
                        <span class="input-group-text">%</span>
                    </div>
                </div>
                <small class="form-text text-muted">Percentage of the vehicle price, e.g. 15 = 15%.</small>
            </div>

            <div class="row">
                <div class="col-6">
                    <button type="submit" class="btn btn-primary btn-block" id="rates-save">
                        <i class="fas fa-save mr-1"></i> Save rates
                    </button>
                </div>
                <div class="col-6">
                    <button type="button" class="btn btn-info btn-block" id="rates-suggest">
                        <i class="fas fa-magic mr-1"></i> AI Suggest
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        var ratesUrl = "{{ url('admin/import-rates/rates') }}";
        var token = document.querySelector('meta[name="csrf-token"]');
        token = token ? token.getAttribute('content') : '';

        function notify(message, type) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: type || 'success',
                    title: message,
                    showConfirmButton: false,
                    timer: 3000
                });
            } else {
                window.alert(message);
            }
        }

        function loadRates() {
            $.get(ratesUrl, function (res) {
                if (!res || !res.success || !res.data) {
                    return;
                }
                var r = res.data;
                $('#freight_rate').val(r.freight_rate);
                $('#insurance_rate').val((r.insurance_rate * 100).toFixed(2));
                $('#customs_duty_rate').val((r.customs_duty_rate * 100).toFixed(2));
                $('#port_handling').val(r.port_handling);
                $('#tax_rate').val((r.tax_rate * 100).toFixed(2));
            });
        }

        $(function () {
            loadRates();

            // AI Suggest rates
            $('#rates-suggest').on('click', function () {
                var $btn = $(this).prop('disabled', true);
                var originalHtml = $btn.html();
                $btn.html('<i class="fas fa-spinner fa-spin mr-1"></i> Analyzing...');

                $.post("{{ url('admin/import-rates/suggest') }}", { _token: token }, function (res) {
                    if (res && res.success && res.rates) {
                        var r = res.rates;
                        $('#freight_rate').val(r.freight_rate);
                        $('#insurance_rate').val((r.insurance_rate * 100).toFixed(2));
                        $('#customs_duty_rate').val((r.customs_duty_rate * 100).toFixed(2));
                        $('#port_handling').val(r.port_handling);
                        $('#tax_rate').val((r.tax_rate * 100).toFixed(2));

                        if (typeof Swal !== 'undefined') {
                            var html = '<p class="mb-2">' + (res.explanation || 'AI-suggested rates based on historical data.') + '</p>';
                            if (res.market_analysis) {
                                html += '<p class="mb-2 small text-muted"><strong>Market Analysis:</strong> ' + res.market_analysis + '</p>';
                            }
                            if (res.recommendations && res.recommendations.length) {
                                html += '<ul class="text-left small mb-2">';
                                res.recommendations.forEach(function (r) {
                                    html += '<li>' + r + '</li>';
                                });
                                html += '</ul>';
                            }
                            html += '<p class="text-muted small mb-0">Source: ' + (res.source || 'ai') + '</p>';

                            Swal.fire({
                                title: 'AI Rate Suggestion',
                                html: html,
                                icon: 'info',
                                confirmButtonText: 'Apply'
                            });
                        } else {
                            alert(res.explanation || 'AI-suggested rates applied.');
                        }
                    } else {
                        notify((res && res.message) || 'Unable to get AI suggestion.', 'error');
                    }
                }).fail(function () {
                    notify('Failed to get AI suggestion. Please try again.', 'error');
                }).always(function () {
                    $btn.prop('disabled', false);
                    $btn.html(originalHtml);
                });
            });

            $('#rates-form').on('submit', function (e) {
                e.preventDefault();

                var payload = {
                    _token: token,
                    freight_rate: parseFloat($('#freight_rate').val()) || 0,
                    insurance_rate: (parseFloat($('#insurance_rate').val()) || 0) / 100,
                    customs_duty_rate: (parseFloat($('#customs_duty_rate').val()) || 0) / 100,
                    port_handling: parseFloat($('#port_handling').val()) || 0,
                    tax_rate: (parseFloat($('#tax_rate').val()) || 0) / 100
                };

                var $btn = $('#rates-save').prop('disabled', true);

                $.ajax({
                    url: ratesUrl,
                    method: 'POST',
                    data: payload,
                    dataType: 'json'
                }).done(function (res) {
                    if (res && res.success) {
                        notify('Import rates saved.');
                        loadRates();
                        window.dispatchEvent(new Event('rate-saved'));
                    } else {
                        notify((res && res.message) || 'Unable to save rates.', 'error');
                    }
                }).fail(function (xhr) {
                    var msg = xhr.responseJSON && xhr.responseJSON.message
                        ? xhr.responseJSON.message
                        : 'Unable to save rates.';
                    notify(msg, 'error');
                }).always(function () {
                    $btn.prop('disabled', false);
                });
            });
        });
    })();
</script>
