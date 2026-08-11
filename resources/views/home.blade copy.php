@extends('layouts.app')

@section('OptionalCSS')
    <style>
        canvas {
            width: 100% !important;
        }
    </style>
@endsection

@section('content')
    {{-- <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
                <div class="info-box-content">
                    <span class="info-box-text">{{ $statistics['clients'] }}</span>
                    <span class="info-box-number">
                        Customers
                    </span>
                </div>
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-wallet"></i></span>


                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <div class="info-box-content">
                    <span class="info-box-text">{{ $statistics['agents'] }}</span>
                    <span class="info-box-number">Users</span>
                </div>
                <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-headphones"></i></span>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>
        <!-- /.col -->

        <!-- fix for small devices only -->
        <div class="clearfix hidden-md-up"></div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <div class="info-box-content">
                    <span class="info-box-text">{{ $statistics['compaigns'] }}</span>
                    <span class="info-box-number">Sales</span>
                </div>
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-double"></i></span>


                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <div class="info-box-content">
                    <span class="info-box-text">{{ $statistics['customers'] }}</span>
                    <span class="info-box-number">Leads Today</span>
                </div>
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-question"></i></span>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>
        <!-- /.col -->
    </div>

    <div class="row">
        <div class="col-12">
            <!-- interactive chart -->
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="far fa-chart-bar"></i>
                        No of Leads
                    </h3>

                    <div class="card-tools w-75">
                        <form id="filter_form" method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="dates"></label>
                                        <select name="compaign_id" id="compaign_id" class="w-100 select2bs4">
                                            <option value="">Select Model</option>
                                            @if (isset($compaigns[0]))
                                                @if (app('request')->input('compaign_id') != "")
                                                    @php
                                                        $selected = app('request')->input('compaign_id');
                                                    @endphp
                                                @else
                                                    @php
                                                        $selected = '';
                                                    @endphp
                                                @endif

                                                @foreach ($compaigns as $row)
                                                    <option value="{{ $row->id }}"
                                                        @if ($selected == $row->id) {{ 'selected' }} @endif>
                                                        {{ $row->compaign_name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="dates"></label>
                                        <select name="client_id" id="client_id" class="w-100 select2bs4">
                                            <option value="">Select Client</option>
                                            @if (isset($clients[0]))
                                                @foreach ($clients as $row)
                                                    <option value="{{ $row->id }}">
                                                        {{ $row->company_name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="dates"></label>
                                        <input type="text" name="dates" id="dates" placeholder="Filter By Dates"
                                            style="height: 36px !important" class="form-control w-100"
                                            value="{{ app('request')->input('dates') }}" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-3 pt-2">
                                    <div class="form group">
                                        <a href="{{ url('/') }}" id="btn-sub" class="btn btn-sm btn-info">Reset</a>
                                        <button type="submit" id="btn-sub" class="btn btn-sm btn-danger">Apply</button>
                                    </div>
                                </div>
                            </div>


                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="myChart" style=""></canvas>
                </div>
            </div>
        </div>
    </div> --}}

    <div class="container">
        <h1>Dashboard</h1>

        <!-- Metrics Summary -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Total Makes</h5>
                        <p class="display-4">{{ $makesCount }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Total Models</h5>
                        <p class="display-4">{{ $modelsCount }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Total Packages</h5>
                        <p class="display-4">{{ $packagesCount }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row">
            <!-- Bar Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Entities Overview</h5>
                        <div id="barChart"></div>
                    </div>
                </div>
            </div>

            <!-- Pie Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Status Distribution</h5>
                        <div id="pieChart"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <!-- Line Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Created Entities Over Time</h5>
                        <div id="lineChart"></div>
                    </div>
                </div>
            </div>

            <!-- Area Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Growth Trends</h5>
                        <div id="areaChart"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('page-scripts')
<!-- Include ApexCharts via CDN -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Bar Chart: Entity Counts
        var barOptions = {
            chart: { type: 'bar', height: 350 },
            series: [{ name: 'Counts', data: [{{ $makesCount }}, {{ $modelsCount }}, {{ $packagesCount }}] }],
            xaxis: { categories: ['Makes', 'Models', 'Packages'] }
        };
        new ApexCharts(document.querySelector("#barChart"), barOptions).render();

        // Pie Chart: Status Distribution
        var pieOptions = {
            chart: { type: 'pie', height: 350 },
            series: [{{ $activeCount }}, {{ $inactiveCount }}],
            labels: ['Active', 'Inactive']
        };
        new ApexCharts(document.querySelector("#pieChart"), pieOptions).render();

        // Line Chart: Created Entities Over Time
        var lineOptions = {
            chart: { type: 'line', height: 350 },
            series: [
                { name: 'Makes', data: [{{ implode(',', $makesByMonth) }}] },
                { name: 'Models', data: [{{ implode(',', $modelsByMonth) }}] },
                { name: 'Packages', data: [{{ implode(',', $packagesByMonth) }}] }
            ],
            xaxis: { categories: {!! json_encode($months) !!} }
        };
        new ApexCharts(document.querySelector("#lineChart"), lineOptions).render();

        // Area Chart: Growth Trends
        var areaOptions = {
            chart: { type: 'area', height: 350 },
            series: [
                { name: 'Makes', data: [{{ implode(',', $makesGrowth) }}] },
                { name: 'Models', data: [{{ implode(',', $modelsGrowth) }}] },
                { name: 'Packages', data: [{{ implode(',', $packagesGrowth) }}] }
            ],
            xaxis: { categories: {!! json_encode($months) !!} }
        };
        new ApexCharts(document.querySelector("#areaChart"), areaOptions).render();
    });
</script>
    <script>
        // var chartData = @json($chartData);
        // var labels = Object.keys(chartData);
        // var values = Object.values(chartData);
        // var max_of_array = Math.max(...values);
        // var min_of_array = Math.min(...values);

        // new Chart("myChart", {
        //     type: "line",
        //     data: {
        //         labels: labels,
        //         datasets: [{
        //             fill: false,
        //             lineTension: 0,
        //             backgroundColor: "rgba(0,0,255,1.0)",
        //             borderColor: "rgba(0,0,255,0.1)",
        //             data: values
        //         }]
        //     },
        //     options: {
        //         responsive: true,
        //         legend: {
        //             display: false
        //         },
        //         scales: {
        //             yAxes: [{
        //                 ticks: {
        //                     min: min_of_array,
        //                     max: max_of_array
        //                 }
        //             }],
        //         }
        //     }
        // });


        // $('input[name="dates"]').daterangepicker({
        //     opens: 'left',
        //     uiLibrary: 'bootstrap4'
        // }, function(start, end, label) {
        //     console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format(
        //         'YYYY-MM-DD'));
        //     $("#f_submit_btn").click();
        // });

        // var old_dates = "{{ app('request')->input('dates') }}";
        // if (old_dates == "") {
        //     $('input[name="dates"]').val(null);
        // }
    </script>
@endpush
