@extends('layouts.app')

@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Visitors Dashboard</h1>
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Home</li>
                        <li class="breadcrumb-item active">Visitors Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <div class="container mt-1">
        <div class="row">
            <div class="col-md-6">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Visits</h5>
                        <p class="card-text">{{ $totalVisits }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Unique Visitors</h5>
                        <p class="card-text">{{ $uniqueVisitors }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Each User Visits Count</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover datatable_listing">
                                <thead>
                                    <tr>
                                        <th>IP Address</th>
                                        <th>Country</th>
                                        <th>Hits</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($groupedVisitors as $visitor)
                                        <tr>
                                            <td>{{ $visitor->ip }}</td>
                                            <td>{{ $visitor->country }}</td>
                                            <td>{{ $visitor->count }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No visitors found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-header">
                        <h4>Most Visited Urls</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover datatable_listing">
                                <thead>
                                    <tr>
                                        <th>Top URLs</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($mostVisitedUrls as $url)
                                        <tr>
                                            <td>{{ $url->url }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>All Visitors Data</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover datatable_listing">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Referrer</th>
                                        <th>IP Address</th>
                                        <th>Country</th>
                                        <th>URL</th>
                                        <th>User Agent</th>
                                        <th>Created At</th>
                                        <th>Updated At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($visitors as $visitor)
                                    @php
                                        $url = (string) url('/');
                                    @endphp
                                        <tr>
                                            <td>{{ $visitor->id }}</td>
                                            <td>{{ $visitor->referer && str_contains($visitor->referer, $url) ? "Web Browser" : ($visitor->referer ?? 'Direct') }}</td>
                                            <td>{{ $visitor->ip }}</td>
                                            <td>{{ $visitor->country }}</td>
                                            <td>{{ $visitor->url }}</td>
                                            <td>{{ $visitor->agent }}</td>
                                            <td>{{ $visitor->created_at }}</td>
                                            <td>{{ $visitor->updated_at }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No visitors found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
