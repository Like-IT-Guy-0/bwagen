@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12 mb-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h4 class="mb-0"><i class="fas fa-percent mr-2"></i>Import Cost Management</h4>
                    <p class="text-muted mb-0">Configure the rates used by the AI import cost estimator and review saved estimates.</p>
                </div>
                <a href="{{ url('/dashboard') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Back to dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-5">
            @include('admin.partials._import-rates-form')
        </div>

        <div class="col-lg-7">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title mb-0"><i class="fas fa-history mr-2"></i>Recent cost estimates</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Vehicle price</th>
                                    <th>Destination</th>
                                    <th>Total landed</th>
                                    <th>By</th>
                                </tr>
                            </thead>
                            <tbody id="rate-history-body">
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Loading&hellip;</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('page-scripts')
    <script>
        (function () {
            var historyUrl = "{{ url('admin/import-rates/history') }}";

            function loadHistory() {
                $.get(historyUrl, function (res) {
                    var $body = $('#rate-history-body');
                    if (!res || !res.success || !res.data || !res.data.history || !res.data.history.length) {
                        $body.html('<tr><td colspan="5" class="text-center text-muted py-4">No cost estimates saved yet.</td></tr>');
                        return;
                    }

                    $body.empty();
                    res.data.history.forEach(function (row) {
                        $body.append(
                            $('<tr>').append(
                                $('<td>').text(row.created_at || ''),
                                $('<td>').text('$' + row.vehicle_price),
                                $('<td>').text(row.destination_country || ''),
                                $('<td>').text('$' + row.total_landed_cost),
                                $('<td>').text(row.created_by || '')
                            )
                        );
                    });
                }).fail(function () {
                    $('#rate-history-body').html('<tr><td colspan="5" class="text-center text-danger py-4">Unable to load history.</td></tr>');
                });
            }

            $(function () {
                loadHistory();
                window.addEventListener('rate-saved', loadHistory);
            });
        })();
    </script>
@endpush