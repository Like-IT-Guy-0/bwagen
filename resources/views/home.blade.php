@extends('layouts.app')

@section('OptionalCSS')
    <style>
        canvas {
            width: 100% !important;
        }

        .logo-slider-container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 14px;
            border: 1px solid #e6ecf2;
            box-shadow: 0 4px 14px rgba(15, 35, 55, .07);
        }

        .logo-slide {
            text-align: center;
            padding: 10px;
        }

        .logo-image {
            max-height: 100px;
            max-width: 100%;
            margin: 0 auto;
            transition: transform 0.3s ease;
            height: 100px;
            object-fit: contain;
            /* Ensures logos fit within the box */
        }

        .logo-image:hover {
            transform: scale(1.1);
            /* Slight zoom on hover */
        }

        .logo-name {
            margin-top: 10px;
            font-size: 16px;
            font-weight: bold;
            color: #343a40;
            /* Dark text for readability */
        }

        .slick-dots {
            bottom: -25px;
            /* Adjust dot positioning */
        }

        .slick-prev,
        .slick-next {
            background-color: #123a56;
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex !important;
            justify-content: center;
            align-items: center;
            opacity: 0.8;
            z-index: 10;
            transition: background-color 0.3s ease;
        }

        .slick-prev:hover,
        .slick-next:hover {
            background-color: #e31e25;
        }

        .slick-prev {
            left: -50px;
            /* Adjust arrow position */
        }

        .slick-next {
            right: -50px;
            /* Adjust arrow position */
        }

        .slick-dots li button:before {
            font-size: 12px;
            /* Smaller dots */
            color: #e31e25;
            /* Brand red dots */
        }

        .slick-dots li.slick-active button:before {
            color: #123a56;
            /* Navy for active */
        }

        /* Style for all ApexCharts */
        .apexcharts-canvas {
            border-radius: 10px !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1) !important;
        }

        .apexcharts-tooltip {
            background-color: #123a56 !important;
            color: #fff !important;
            font-weight: 600;
        }

        .apexcharts-xaxis-label,
        .apexcharts-yaxis-label {
            font-size: 14px;
            font-weight: 600;
            color: #6c757d !important;
        }

        .slick-slide {
            transition: transform 0.3s ease;
        }

        /* Colorful gradient stat cards */
        .bw-stat-card {
            display: flex;
            align-items: center;
            background: #fff;
            border-radius: 14px;
            padding: 20px 22px;
            margin-bottom: 1.25rem;
            border: 1px solid #e6ecf2;
            box-shadow: 0 4px 14px rgba(15, 35, 55, .07);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .bw-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(15, 35, 55, .12);
        }

        .bw-stat-icon {
            width: 62px;
            height: 62px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #fff;
            margin-right: 18px;
            flex: 0 0 62px;
        }

        .bw-stat-red .bw-stat-icon {
            background: linear-gradient(135deg, #ff4d3d, #c8102e);
            box-shadow: 0 8px 18px rgba(200, 16, 46, .35);
        }

        .bw-stat-navy .bw-stat-icon {
            background: linear-gradient(135deg, #1c5580, #071b2b);
            box-shadow: 0 8px 18px rgba(7, 27, 43, .35);
        }

        .bw-stat-amber .bw-stat-icon {
            background: linear-gradient(135deg, #ffc94d, #f59e0b);
            box-shadow: 0 8px 18px rgba(245, 158, 11, .35);
        }

        .bw-stat-label {
            display: block;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 13px;
            font-weight: 600;
            color: #647586;
        }

        .bw-stat-value {
            display: block;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 42px;
            font-weight: 700;
            line-height: 1.05;
            color: #071b2b;
        }

        .bw-stat-red .bw-stat-value {
            color: #c8102e;
        }

        .bw-stat-amber .bw-stat-value {
            color: #d97706;
        }

        /* Chart header icon accents */
        .bw-ico-red { color: #e31e25; }
        .bw-ico-navy { color: #1c5580; }
        .bw-ico-amber { color: #f59e0b; }
        .bw-ico-green { color: #1c8f5a; }
        .bw-ico-sky { color: #3aa0ff; }
        .bw-ico-purple { color: #8e44ad; }
        .bw-ico-orange { color: #ff7043; }
        .bw-ico-teal { color: #00bcd4; }
    </style>
    <!-- Include Slick Carousel -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick-theme.css" />
@endsection

@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Dashboard</h1>
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Home</li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <!-- Slider Section -->
        <div class="logo-slider-container">
            <h5 class="mb-3" style="font-family: 'Barlow Condensed', sans-serif; font-size: 20px; letter-spacing: .5px; color: #071b2b;">
                <i class="fas fa-car bw-ico-red mr-2"></i>Browse by Brand
            </h5>
            <div class="logo-slider">
                @foreach ($makes as $make)
                    <div class="logo-slide">
                        <a href="{{ url('make/show/' . $make->id) }}" target="_blank">
                            <img src="{{ asset('uploads/make/images/' . $make->logo) }}" alt="{{ $make->name }}"
                                class="logo-image">
                            <p class="logo-name">{{ $make->name }}</p>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Metrics Summary -->
        <div class="row mb-4">
            <div class="col-md-4 col-sm-6">
                <div class="bw-stat-card bw-stat-red">
                    <div class="bw-stat-icon"><i class="fas fa-car-side"></i></div>
                    <div class="bw-stat-info">
                        <span class="bw-stat-label">Total Makes</span>
                        <span class="bw-stat-value">{{ $makesCount }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="bw-stat-card bw-stat-navy">
                    <div class="bw-stat-icon"><i class="fas fa-layer-group"></i></div>
                    <div class="bw-stat-info">
                        <span class="bw-stat-label">Total Models</span>
                        <span class="bw-stat-value">{{ $modelsCount }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="bw-stat-card bw-stat-amber">
                    <div class="bw-stat-icon"><i class="fas fa-box-open"></i></div>
                    <div class="bw-stat-info">
                        <span class="bw-stat-label">Total Packages</span>
                        <span class="bw-stat-value">{{ $packagesCount }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row">
            <!-- Bar Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-chart-bar bw-ico-red mr-2"></i>Entities Overview</h5>
                    </div>
                    <div class="card-body">
                        <div id="barChart"></div>
                    </div>
                </div>
            </div>

            <!-- Pie Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-check-double bw-ico-green mr-2"></i>Status Distribution</h5>
                    </div>
                    <div class="card-body">
                        <div id="pieChart"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <!-- Line Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-chart-line bw-ico-sky mr-2"></i>Created Entities Over Time</h5>
                    </div>
                    <div class="card-body">
                        <div id="lineChart"></div>
                    </div>
                </div>
            </div>

            <!-- Area Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-chart-area bw-ico-amber mr-2"></i>Growth Trends</h5>
                    </div>
                    <div class="card-body">
                        <div id="areaChart"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <!-- Category Stock Count Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-shapes bw-ico-purple mr-2"></i>Stock by Category</h5>
                    </div>
                    <div class="card-body">
                        <div id="categoryStockCount"></div>
                    </div>
                </div>
            </div>

            <!-- Fuel Type Stock Count Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-gas-pump bw-ico-teal mr-2"></i>Stock by Fuel Type</h5>
                    </div>
                    <div class="card-body">
                        <div id="fuelStockCount"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Price Distribution Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-coins bw-ico-amber mr-2"></i>Price Distribution</h5>
                    </div>
                    <div class="card-body">
                        <div id="priceDistribution"></div>
                    </div>
                </div>
            </div>

            <!-- Price vs Mileage Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-road bw-ico-navy mr-2"></i>Price vs Mileage</h5>
                    </div>
                    <div class="card-body">
                        <div id="priceVsMileage"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Count by Country -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-globe bw-ico-green mr-2"></i>Stocks by Country</h5>
                    </div>
                    <div class="card-body">
                        <div id="countryStockCount"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <!-- Leads by Country Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-map-marked-alt bw-ico-orange mr-2"></i>Leads by Destination Country</h5>
                    </div>
                    <div class="card-body">
                        <div id="leadsByCountry"></div>
                    </div>
                </div>
            </div>

            <!-- Leads by Status Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-tasks bw-ico-red mr-2"></i>Leads by Status</h5>
                    </div>
                    <div class="card-body">
                        <div id="leadsByStatus"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Leads Created Over Time -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-chart-line bw-ico-purple mr-2"></i>Leads Created Over Time</h5>
                    </div>
                    <div class="card-body">
                        <div id="leadsOverTime"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('page-scripts')
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>
    <!-- Include ApexCharts via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        // Bwagen brand chart palette (shared by the chart blocks below)
        var BW_PALETTE = ['#e31e25', '#123a56', '#ffb400', '#1c8f5a', '#3aa0ff', '#8e44ad', '#ff7043', '#00bcd4'];
        document.addEventListener("DOMContentLoaded", function() {
            // Bar Chart: Entity Counts
            var barOptions = {
                chart: {
                    type: 'bar',
                    height: 350,
                    toolbar: {
                        show: false // Hides the toolbar if you don't need it
                    }
                },
                series: [{
                    name: 'Counts',
                    data: [{{ $makesCount }}, {{ $modelsCount }}, {{ $packagesCount }}]
                }],
                xaxis: {
                    categories: ['Makes', 'Models', 'Packages'],
                    labels: {
                        style: {
                            fontSize: '14px',
                            fontWeight: 600,
                            colors: ['#6c757d'] // Subtle gray for axis labels
                        }
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '45%',
                        endingShape: 'rounded'
                    }
                },
                dataLabels: {
                    enabled: false
                },
                fill: {
                    opacity: 0.9,
                    colors: ['#e31e25', '#123a56', '#ffb400'], // Brand colors for each bar
                },
                grid: {
                    borderColor: '#e3e3e3',
                    strokeDashArray: 5
                }
            };
            new ApexCharts(document.querySelector("#barChart"), barOptions).render();


            // Pie Chart: Status Distribution
            var pieOptions = {
                chart: {
                    type: 'pie',
                    height: 350
                },
                series: [{{ $activeCount }}, {{ $inactiveCount }}],
                labels: ['Active', 'Inactive'],
                colors: ['#1c8f5a', '#e31e25'], // Green for Active, Brand red for Inactive
                legend: {
                    position: 'bottom',
                    labels: {
                        useSeriesColors: true
                    }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '65%',
                            labels: {
                                show: true,
                                name: {
                                    fontSize: '16px',
                                    fontWeight: 600,
                                    color: '#6c757d'
                                },
                                value: {
                                    fontSize: '20px',
                                    fontWeight: 700,
                                    color: '#343a40'
                                }
                            }
                        }
                    }
                }
            };
            new ApexCharts(document.querySelector("#pieChart"), pieOptions).render();


            // Line Chart: Created Entities Over Time
            var lineOptions = {
                chart: {
                    type: 'line',
                    height: 350,
                    toolbar: {
                        show: false
                    }
                },
                series: [{
                    name: 'Makes',
                    data: [{{ implode(',', $makesByMonth) }}]
                }, {
                    name: 'Models',
                    data: [{{ implode(',', $modelsByMonth) }}]
                }, {
                    name: 'Packages',
                    data: [{{ implode(',', $packagesByMonth) }}]
                }],
                xaxis: {
                    categories: {!! json_encode($months) !!},
                    labels: {
                        style: {
                            fontSize: '14px',
                            fontWeight: 600,
                            colors: ['#6c757d']
                        }
                    }
                },
                markers: {
                    size: 6,
                    colors: ['#ffffff'],
                    strokeColors: ['#e31e25', '#ffb400', '#3aa0ff'],
                    strokeWidth: 2
                },
                stroke: {
                    width: 3,
                    curve: 'smooth' // Smooth curves for the lines
                },
                fill: {
                    opacity: 0.3
                },
                colors: ['#e31e25', '#ffb400', '#3aa0ff'], // Brand palette per series
                grid: {
                    borderColor: '#e3e3e3',
                    strokeDashArray: 5
                }
            };
            new ApexCharts(document.querySelector("#lineChart"), lineOptions).render();


            // Area Chart: Growth Trends
            var areaOptions = {
                chart: {
                    type: 'area',
                    height: 350,
                    toolbar: {
                        show: false
                    }
                },
                series: [{
                    name: 'Makes',
                    data: [{{ implode(',', $makesGrowth) }}]
                }, {
                    name: 'Models',
                    data: [{{ implode(',', $modelsGrowth) }}]
                }, {
                    name: 'Packages',
                    data: [{{ implode(',', $packagesGrowth) }}]
                }],
                xaxis: {
                    categories: {!! json_encode($months) !!},
                    labels: {
                        style: {
                            fontSize: '14px',
                            fontWeight: 600,
                            colors: ['#6c757d']
                        }
                    }
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 0.5,
                        opacityFrom: 0.5,
                        opacityTo: 0.2,
                        stops: [0, 90, 100]
                    }
                },
                markers: {
                    size: 5,
                    colors: ['#ffffff'],
                    strokeColors: ['#e31e25', '#ffb400', '#3aa0ff'],
                    strokeWidth: 2
                },
                stroke: {
                    width: 3,
                    curve: 'smooth'
                },
                colors: ['#e31e25', '#ffb400', '#3aa0ff'], // Brand palette per series
                grid: {
                    borderColor: '#e3e3e3',
                    strokeDashArray: 5
                }
            };
            new ApexCharts(document.querySelector("#areaChart"), areaOptions).render();

        });

        $(document).ready(function() {
            $('.logo-slider').slick({
                slidesToShow: 5,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2500, // Faster autoplay
                dots: true,
                arrows: false,
                responsive: [{
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                        }
                    },
                    {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 2,
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                        }
                    }
                ]
            });
        });
    </script>

    <script>
        // Category Stock Count
        var categoryOptions = {
            chart: {
                type: 'pie',
                height: 350
            },
            colors: BW_PALETTE,
            series: {!! json_encode($stockCountByCategory->pluck('count')->toArray()) !!},
            labels: {!! json_encode($stockCountByCategory->pluck('category')->toArray()) !!}
        };
        new ApexCharts(document.querySelector("#categoryStockCount"), categoryOptions).render();

        // Fuel Type Stock Count
        var fuelOptions = {
            chart: {
                type: 'bar',
                height: 350
            },
            colors: BW_PALETTE,
            plotOptions: {
                bar: {
                    distributed: true,
                    columnWidth: '45%'
                }
            },
            series: [{
                name: 'Stock Count',
                data: {!! json_encode($stockCountByFuel->pluck('count')->toArray()) !!}
            }],
            xaxis: {
                categories: {!! json_encode($stockCountByFuel->pluck('fuel')->toArray()) !!}
            }
        };
        new ApexCharts(document.querySelector("#fuelStockCount"), fuelOptions).render();

        // Price Distribution (Histogram)
        var priceOptions = {
            chart: {
                type: 'histogram',
                height: 350
            },
            colors: BW_PALETTE,
            plotOptions: {
                bar: {
                    distributed: true
                }
            },
            series: [{
                name: 'Price',
                data: {!! json_encode($priceDistribution->pluck('price')->toArray()) !!}
            }]
        };
        new ApexCharts(document.querySelector("#priceDistribution"), priceOptions).render();

        // Price vs Mileage (Scatter plot)
        var priceVsMileageOptions = {
            chart: {
                type: 'scatter',
                height: 350
            },
            colors: ['#3aa0ff'],
            series: [{
                name: 'Price vs Mileage',
                data: {!! json_encode(
                    $priceVsMileage->map(function ($stock) {
                            return [$stock->price, $stock->mileage];
                        })->toArray(),
                ) !!}
            }],
            xaxis: {
                title: {
                    text: 'Price'
                }
            },
            yaxis: {
                title: {
                    text: 'Mileage'
                }
            }
        };
        new ApexCharts(document.querySelector("#priceVsMileage"), priceVsMileageOptions).render();

        // Stock Count by Country
        var countryOptions = {
            chart: {
                type: 'bar',
                height: 350
            },
            colors: BW_PALETTE,
            plotOptions: {
                bar: {
                    distributed: true,
                    columnWidth: '45%'
                }
            },
            series: [{
                name: 'Stock Count',
                data: {!! json_encode($stockCountByCountry->pluck('count')->toArray()) !!}
            }],
            xaxis: {
                categories: {!! json_encode($stockCountByCountry->pluck('country')->toArray()) !!}
            }
        };
        new ApexCharts(document.querySelector("#countryStockCount"), countryOptions).render();
    </script>
    <script>
        // Leads by Country Chart (Bar)
        var countryOptions = {
            chart: {
                type: 'bar',
                height: 350
            },
            colors: BW_PALETTE,
            plotOptions: {
                bar: {
                    distributed: true,
                    columnWidth: '45%'
                }
            },
            series: [{
                name: 'Leads Count',
                data: {!! json_encode($leadsByCountry->pluck('count')->toArray()) !!}
            }],
            xaxis: {
                categories: {!! json_encode($leadsByCountry->pluck('destination_country')->toArray()) !!}
            }
        };
        new ApexCharts(document.querySelector("#leadsByCountry"), countryOptions).render();

        // Leads by Status Chart (Pie)
        var statusOptions = {
            chart: {
                type: 'pie',
                height: 350
            },
            colors: BW_PALETTE,
            series: {!! json_encode($leadsByStatus->pluck('count')->toArray()) !!},
            labels: {!! json_encode($leadsByStatus->pluck('status')->toArray()) !!}
        };
        new ApexCharts(document.querySelector("#leadsByStatus"), statusOptions).render();

        // Leads Created Over Time Chart (Line)
        var timeOptions = {
            chart: {
                type: 'line',
                height: 350
            },
            colors: ['#e31e25'],
            stroke: {
                width: 3,
                curve: 'smooth'
            },
            series: [{
                name: 'Leads Created',
                data: {!! json_encode($leadsByMonth->pluck('count')->toArray()) !!}
            }],
            xaxis: {
                categories: {!! json_encode($leadsByMonth->pluck('month')->toArray()) !!},
                title: {
                    text: 'Month'
                }
            }
        };
        new ApexCharts(document.querySelector("#leadsOverTime"), timeOptions).render();
    </script>
@endpush
