@extends('layouts.app')

@section('OptionalCSS')
    <style>
        canvas {
            width: 100% !important;
        }

        .logo-slider-container {
            background-color: #f8f9fa;
            /* Light background for contrast */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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
            background-color: #343a40;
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
            background-color: #007bff;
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
            color: #007bff;
            /* Blue dots */
        }

        .slick-dots li.slick-active button:before {
            color: #343a40;
            /* Darker dot for active */
        }

        /* Style for all ApexCharts */
        .apexcharts-canvas {
            border-radius: 10px !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1) !important;
        }

        .apexcharts-tooltip {
            background-color: #343a40 !important;
            color: #fff !important;
            font-weight: 600;
        }

        .apexcharts-xaxis-label,
        .apexcharts-yaxis-label {
            font-size: 14px;
            font-weight: 600;
            color: #6c757d !important;
        }

        .apexcharts-title-text {
            font-size: 20px;
            font-weight: 700;
            color: #343a40 !important;
            margin-bottom: 10px;
        }

        .slick-slide {
            transition: transform 0.3s ease;
        }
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
        <br>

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

    <div class="container">
        <!-- Category Stock Count Chart -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div id="categoryStockCount" class="mb-4"></div>
                </div>
            </div>
        </div>


        <!-- Fuel Type Stock Count Chart -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div id="fuelStockCount" class="mb-4"></div>
                </div>
            </div>
        </div>

        <!-- Price Distribution Chart -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div id="priceDistribution" class="mb-4"></div>
                </div>
            </div>
        </div>

        <!-- Price vs Mileage Chart -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div id="priceVsMileage" class="mb-4"></div>
                </div>
            </div>
        </div>

        <!-- Stock Count by Country -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div id="countryStockCount" class="mb-4"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Leads by Country Chart -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div id="leadsByCountry" class="mb-4"></div>
                </div>
            </div>
        </div>

        <!-- Leads by Status Chart -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div id="leadsByStatus" class="mb-4"></div>
                </div>
            </div>
        </div>

        <!-- Leads Created Over Time -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div id="leadsOverTime" class="mb-4"></div>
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
                    colors: ['#007bff', '#28a745', '#dc3545'], // Set specific colors for each bar
                },
                grid: {
                    borderColor: '#e3e3e3',
                    strokeDashArray: 5
                },
                title: {
                    text: 'Entity Counts',
                    style: {
                        fontSize: '20px',
                        fontWeight: 700,
                        color: '#343a40'
                    }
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
                colors: ['#28a745', '#dc3545'], // Green for Active, Red for Inactive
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
                },
                title: {
                    text: 'Status Distribution',
                    style: {
                        fontSize: '20px',
                        fontWeight: 700,
                        color: '#343a40'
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
                    strokeColors: '#007bff',
                    strokeWidth: 2
                },
                stroke: {
                    width: 3,
                    curve: 'smooth' // Smooth curves for the lines
                },
                fill: {
                    opacity: 0.3
                },
                colors: ['#007bff', '#28a745', '#dc3545'], // Custom line colors for each series
                title: {
                    text: 'Entities Created Over Time',
                    style: {
                        fontSize: '20px',
                        fontWeight: 700,
                        color: '#343a40'
                    }
                },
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
                    strokeColors: '#007bff',
                    strokeWidth: 2
                },
                stroke: {
                    width: 3,
                    curve: 'smooth'
                },
                title: {
                    text: 'Growth Trends Over Time',
                    style: {
                        fontSize: '20px',
                        fontWeight: 700,
                        color: '#343a40'
                    }
                },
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
            series: {!! json_encode($stockCountByCategory->pluck('count')->toArray()) !!},
            labels: {!! json_encode($stockCountByCategory->pluck('category')->toArray()) !!},
            title: {
                text: 'Stock by Category',
                align: 'center',
                style: {
                    fontSize: '20px',
                    fontWeight: 700
                }
            }
        };
        new ApexCharts(document.querySelector("#categoryStockCount"), categoryOptions).render();

        // Fuel Type Stock Count
        var fuelOptions = {
            chart: {
                type: 'bar',
                height: 350
            },
            series: [{
                name: 'Stock Count',
                data: {!! json_encode($stockCountByFuel->pluck('count')->toArray()) !!}
            }],
            xaxis: {
                categories: {!! json_encode($stockCountByFuel->pluck('fuel')->toArray()) !!},
            },
            title: {
                text: 'Stock by Fuel Type',
                align: 'center',
                style: {
                    fontSize: '20px',
                    fontWeight: 700
                }
            }
        };
        new ApexCharts(document.querySelector("#fuelStockCount"), fuelOptions).render();

        // Price Distribution (Histogram)
        var priceOptions = {
            chart: {
                type: 'histogram',
                height: 350
            },
            series: [{
                name: 'Price',
                data: {!! json_encode($priceDistribution->pluck('price')->toArray()) !!}
            }],
            title: {
                text: 'Price Distribution',
                align: 'center',
                style: {
                    fontSize: '20px',
                    fontWeight: 700
                }
            }
        };
        new ApexCharts(document.querySelector("#priceDistribution"), priceOptions).render();

        // Price vs Mileage (Scatter plot)
        var priceVsMileageOptions = {
            chart: {
                type: 'scatter',
                height: 350
            },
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
            },
            title: {
                text: 'Price vs Mileage',
                align: 'center',
                style: {
                    fontSize: '20px',
                    fontWeight: 700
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
            series: [{
                name: 'Stock Count',
                data: {!! json_encode($stockCountByCountry->pluck('count')->toArray()) !!}
            }],
            xaxis: {
                categories: {!! json_encode($stockCountByCountry->pluck('country')->toArray()) !!},
            },
            title: {
                text: 'Stocks by Country',
                align: 'center',
                style: {
                    fontSize: '20px',
                    fontWeight: 700
                }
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
            series: [{
                name: 'Leads Count',
                data: {!! json_encode($leadsByCountry->pluck('count')->toArray()) !!}
            }],
            xaxis: {
                categories: {!! json_encode($leadsByCountry->pluck('destination_country')->toArray()) !!}
            },
            title: {
                text: 'Leads by Destination Country',
                align: 'center',
                style: {
                    fontSize: '20px',
                    fontWeight: 700
                }
            }
        };
        new ApexCharts(document.querySelector("#leadsByCountry"), countryOptions).render();

        // Leads by Status Chart (Pie)
        var statusOptions = {
            chart: {
                type: 'pie',
                height: 350
            },
            series: {!! json_encode($leadsByStatus->pluck('count')->toArray()) !!},
            labels: {!! json_encode($leadsByStatus->pluck('status')->toArray()) !!},
            title: {
                text: 'Leads by Status',
                align: 'center',
                style: {
                    fontSize: '20px',
                    fontWeight: 700
                }
            }
        };
        new ApexCharts(document.querySelector("#leadsByStatus"), statusOptions).render();

        // Leads Created Over Time Chart (Line)
        var timeOptions = {
            chart: {
                type: 'line',
                height: 350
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
            },
            title: {
                text: 'Leads Created Over Time',
                align: 'center',
                style: {
                    fontSize: '20px',
                    fontWeight: 700
                }
            }
        };
        new ApexCharts(document.querySelector("#leadsOverTime"), timeOptions).render();
    </script>
@endpush
