<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bwagen Admin Dashboard - Import Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/minimalist-font-awesome.min.css">
</head>
<body>
    <div class="container-fluid px-4 py-4">
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
            <div class="container">
                <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-truck me-2"></i>Bwagen Admin
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarnav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-house-door me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.import-rates') }}">
                                <i class="bi bi-currency-exchange me-1"></i> Import Rates
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="bi bi-bar-chart me-1"></i> Reports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="bi bi-person me-1"></i> Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('logout') }}" method="POST">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <main class="mt-5">
            <div class="row">
                <div class="col-12">
                    <h2><i class="bi bi-truck me-2"></i>Import Cost Management</h2>
                    <p class="text-muted">Configure import costs and view history</p>
                </div>
            </div>

            <div class="row mt-4">
                <!-- Rates Form Column -->
                <div class="col-12 col-md-6 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Configure Import Rates</h5>
                        </div>
                        <div class="card-body">
                            @include('admin.partials._import-rates-form')
                        </div>
                    </div>
                </div>

                <!-- Current Rates Display Column -->
                <div class="col-12 col-md-6 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Current Rates</h5>
                        </div>
                        <div class="card-body">
                            <div id="current-rates-display">
                                <p class="mb-2"><strong>Freight Rate:</strong> ${{ number_format(old('freight_rate', 500), 2) }}</p>
                                <p class="mb-2"><strong>Insurance Rate:</strong> {{ number_format(old('insurance_rate', 1.5), 2) }}%</p>
                                <p class="mb-2"><strong>Customs Duty Rate:</strong> {{ number_format(old('customs_duty_rate', 25), 2) }}%</p>
                                <p class="mb-2"><strong>Port Handling:</strong> ${{ number_format(old('port_handling', 200), 2) }}</p>
                                <p class="mb-2"><strong>Tax Rate:</strong> {{ number_format(old('tax_rate', 15), 2) }}%</p>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary w-100" 
                    onclick="location.href='{{ route('admin.import-rates)' }'"
                    style="margin-top: 10px;">
                        Edit Rates
                    </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cost History Section -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-warning text-white">
                            <h5 class="mb-0">Cost History (Last 10)</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">Date</th>
                                            <th scope="col">Vehicle Price</th>
                                            <th scope="col">Destination</th>
                                            <th scope="col">Total Landed</th>
                                            <th scope="col">By</th>
                                        </tr>
                                    </thead>
                                    <tbody id="cost-history-table">
                                        <!-- Will be populated via AJAX -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    // Load cost history
    $(document).ready(function() {
        loadCostHistory();
    });

    function loadCostHistory() {
        // Session-authed admin route; the old /api/import-rates/* endpoints required
        // an API token the users table cannot provide and always returned 401.
        $.get('{{ url('admin/import-rates/history') }}', function(response) {
            if (response.success && response.data && response.data.history.length > 0) {
                const histories = response.data.history;
                const tbody = $('#cost-history-table');
                tbody.empty();
                
                histories.forEach(function(item) {
                    const row = `
                        <tr>
                            <td>${item.created_at}</td>
                            <td>$${item.vehicle_price}</td>
                            <td>${item.destination_country}</td>
                            <td>$${item.total_landed_cost}</td>
                            <td>${item.created_by}</td>
                        </tr>
                    `;
                    tbody.append(row);
                });
                
                // Show empty state if no history
                if (histories.length === 0) {
                    tbody.html('<tr><td colspan="5" class="text-center py-4">No cost estimates yet</td></tr>');
                }
            }
        });
    }
    </script>
</body>
</html>