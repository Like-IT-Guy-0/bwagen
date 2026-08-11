@extends('layouts.web.app')

@section('content')
    <!-- owl carousel -->
    <link href="{{ asset('web/css/owl.transitions.css') }}" rel="stylesheet">
    <link href="{{ asset('web/css/owl.carousel.css') }}" rel="stylesheet">

    <header>
        <div class="main-header-inner">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="heading-inner">
                            {{ $data->make->name ?? 'Unknown Make' }} {{ $data->model->name ?? 'Unknown Model' }}
                            {{ ' | ' . $data->registration_year ?? 'N/A' }}
                        </div>

                        <div class="breadcrumb">
                            <a href="{{ url('/') }}">Home</a> / <a href="{{ url('/') }}">Used Cars</a> /
                            {{ $data->make->name ?? 'Unknown Make' }} {{ $data->model->name ?? 'Unknown Model' }}
                            {{ ' | ' . $data->registration_year ?? 'N/A' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container vechile-detail-page mt-30" id="vechile-detail-page">
        <div class="row mt-10 mb-10">
            <div class="col-md-6  ">
                <div class="col-md-12 mb-20">
                    <div id="sync1" class="owl-carousel">
                        <div class="item">
                            <img id="MainContent_rptImages_img_0" class="vehicle-detail" alt="{{ $data->title_image }}"
                                src="{{ asset('uploads/stock/images/' . $data->title_image) }}" loading="lazy" />
                        </div>

                        @foreach (explode(',', $data->images) as $key => $image)
                            @php
                                $image = str_replace('"','',$image);
                                $image = str_replace('[','',$image);
                                $image = str_replace(']','',$image);
                            @endphp
                            @if($image)
                                <div class="item">
                                    <img id="MainContent_rptImages_img_{{ $key + 1 }}" class="vehicle-detail"
                                        alt=""
                                        src="{{ asset('uploads/stock/images/' . str_replace('"', '', $image)) }}" loading="lazy" />
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <div id="sync2" class="owl-carousel">
                        <div class="item">
                            <img id="MainContent_rptImages2_img_0" class="vehicle-detail" alt="{{ $data->title_image }}"
                                src="{{ asset('uploads/stock/images/' . $data->title_image) }}" loading="lazy" />
                        </div>

                        @foreach (explode(',', $data->images) as $key => $image)
                            @php
                                $image = str_replace('"','',$image);
                                $image = str_replace('[','',$image);
                                $image = str_replace(']','',$image);
                            @endphp
                            @if($image)
                                <div class="item">
                                    <img id="MainContent_rptImages2_img_{{ $key + 1 }}" class="vehicle-detail"
                                        alt="{{$image}}"
                                        src="{{ asset('uploads/stock/images/' . $image) }}" />
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-md-6 gray-bg">
                <div class="heading">
                    {{ $data->make->name ?? 'Unknown Make' }} {{ $data->model->name ?? 'Unknown Model' }}
                    {{ ' | ' . $data->registration_year ?? 'N/A' }}
                </div>
                <div class="basic-detail">
                    {{-- 1629 --}}
                </div>


                <div class="col-md-6 price">
                    Current Price <span style="padding-bottom: 20px !important;">
                        {{ config('global.amount_currency') }} {{ "FOB(".number_format($data->price).")" }}
                    </span>

                </div>

                <div class="col-md-6 price">
                    <span>{{ isset($data->fstock_action->value) ? strtoupper($data->fstock_action->value) : "" }}</span>
                    <br />
                </div>

                <div class="col-md-12">
                    <a class="mt-10 mb-10 KI-btn btn-fullwith" href="#divDetails">Get A Price Quote Now</a>

                </div>

                <div class="col-md-12 mb-20">
                    <div class="heading-small">Stock Details</div>
                    <hr class="hr-sep">
                </div>

                {{-- <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Ref. No.</div>
                    <div class="col-md-7">
                        <strong>
                            1629</strong>
                    </div>
                </div> --}}

                <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Chassis No.</div>
                    <div class="col-md-7">
                        <strong>{{ $data->chassis_number }}</strong>
                    </div>
                </div>

                <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Engine Size</div>
                    <div class="col-md-7">
                        <strong>{{ $data->engine_stock }} cc</strong>
                    </div>
                </div>
                <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Location</div>
                    <div class="col-md-7">
                        <strong>{{ strtoupper($data->fcountry->value) }}</strong>
                    </div>
                </div>
                <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Package</div>
                    <div class="col-md-7">
                        <strong>{{ $data->package->name }}</strong>
                    </div>
                </div>
                <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Drive</div>
                    <div class="col-md-7">
                        <strong>{{ $data->fdrive->value }}</strong>
                    </div>
                </div>
                <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Transmission</div>
                    <div class="col-md-7">
                        <strong>{{ $data->ftransmission->value }}</strong>
                    </div>
                </div>
                <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Registration</div>
                    <div class="col-md-7">
                        <strong>{{ $data->registration_year . ' / ' . $data->registration_month }}</strong>
                    </div>
                </div>
                <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Manufacture</div>
                    <div class="col-md-7">
                        <strong>{{ $data->manufacture_year . ' / ' . $data->manufacture_month }}</strong>
                    </div>
                </div>
                <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Mileage</div>
                    <div class="col-md-7">
                        <strong>{{ $data->mileage }} km</strong>
                    </div>
                </div>
                {{-- <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Engine Code</div>
                    <div class="col-md-7">
                        <strong>
                        </strong>
                    </div>
                </div> --}}
                <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Steering</div>
                    <div class="col-md-7">
                        <strong>{{ $data->fsteering->value }}</strong>
                    </div>
                </div>
                <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Ext. Color</div>
                    <div class="col-md-7">
                        <strong>{{ $data->fcolor->value }}</strong>
                    </div>
                </div>
                <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Fuel</div>
                    <div class="col-md-7">
                        <strong>{{ $data->ffuel->value }}</strong>
                    </div>
                </div>
                <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Seats</div>
                    <div class="col-md-7">
                        <strong>{{ $data->seats }}</strong>
                    </div>
                </div>

                <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Doors</div>
                    <div class="col-md-7">
                        <strong>{{ $data->doors }}</strong>
                    </div>
                </div>

                <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Weight</div>
                    <div class="col-md-7">
                        {{-- <strong>{{ $data->weight }}</strong> --}}
                        <strong>{{ "-" }}</strong>
                    </div>
                </div>
                {{-- <div class="col-md-6 stock-detail">
                    <div class="col-md-5">Max. Cap</div>
                    <div class="col-md-7">
                        <strong>
                            kg</strong>
                    </div>
                </div> --}}
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 ">
                <div class="col-md-12 mb-20">
                    <div class="heading-small">Accessories & Options</div>
                    <hr class="hr-sep">
                </div>
                <div class="col-md-3 accessories">
                    <ul id="MainContent_ul1">
                        <li id="MainContent_liHasCDPlayer" class="{{ in_array("cd_player",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">CD Player</li>
                        <li id="MainContent_liHasPowerSteering" class="{{ in_array("power_steering",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Power Steering</li>
                        <li id="MainContent_liHasAirbag" class="{{ in_array("airbag",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Airbag</li>
                        <li id="MainContent_liHasTV" class="{{ in_array("tv",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">TV</li>
                        <li id="MainContent_liHasRearSpoiler" class="{{ in_array("rear_spoiler",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Rear Spoiler</li>
                        <li id="MainContent_liHasWheelSpanner" class="{{ in_array("wheel_spanner",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Wheel Spanner</li>
                        <li id="MainContent_liHasKeylessEntry" class="{{ in_array("keyless_entry",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Keyless Entry</li>
                        <li id="MainContent_liHasAllowWheels" class="{{ in_array("alloy_wheels",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Alloy Wheels</li>
                        <li id="MainContent_liHasABS" class="{{ in_array("abs",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">ABS</li>

                    </ul>
                </div>
                <div class="col-md-3 accessories">
                    <ul id="MainContent_ul2">
                        <li id="MainContent_liHasSunRoof" class="{{ in_array("sunroof",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Sun Roof </li>
                        <li id="MainContent_liHasPowerWindow" class="{{ in_array("power_window",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Power Window</li>
                        <li id="MainContent_liHasAMFMRadio" class="{{ in_array("radio",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">AM/FM Radio</li>
                        <li id="MainContent_liHasPowerSeat" class="{{ in_array("power_seat",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Power Seat</li>
                        <li id="MainContent_liHasCentralLocking" class="{{ in_array("central_locking",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Cental Locking</li>
                        <li id="MainContent_liHasFogLights" class="{{ in_array("fog_lights",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Fog Lights</li>
                        <li id="MainContent_liHasOneOwner" class="{{ in_array("one_owner",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">One Owner</li>
                        <li id="MainContent_liHasPowerMirror" class="{{ in_array("power_mirror",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Power Mirror</li>
                        <li id="MainContent_liHasSideSkirts" class="{{ in_array("side_skirts",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Side Skirts</li>
                    </ul>
                </div>
                <div class="col-md-3 accessories">
                    <ul id="MainContent_ul3">
                        <li id="MainContent_liHasLeatherSuit" class="{{ in_array("leather_seat",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Leather Seat</li>
                        <li id="MainContent_liHasAC" class="{{ in_array("air_conditioning",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">A/C</li>
                        <li id="MainContent_liHasCDChanger" class="{{ in_array("cd_changer",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">CD Changer</li>
                        <li id="MainContent_liHasBackTire" class="{{ in_array("back_tire",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Back Tire</li>
                        <li id="MainContent_liHasJack" class="{{ in_array("jack",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Jack</li>
                        <li id="MainContent_liHasBackCamera" class="{{ in_array("back_camera",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Back Camera</li>
                        <li id="MainContent_liHasNavigation" class="{{ in_array("navigation",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Navigation</li>
                        <li id="MainContent_liHasSpareTire" class="{{ in_array("spare_tire",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Spare Tire</li>
                        <li id="MainContent_liHasPushStart" class="{{ in_array("push_start",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Push Start</li>
                    </ul>
                </div>
                <div class="col-md-3 accessories">
                    <ul id="MainContent_ul4">
                        <li id="MainContent_liHasFrontLipSpoiler" class="{{ in_array("front_lip_spoiler",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Front Lip Spoiler</li>
                        <li id="MainContent_liHasNonSmoker" class="{{ in_array("non_smoker",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Non-Smoker</li>
                        <li id="MainContent_liHasSideAirbag" class="{{ in_array("side_airbag",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Side Airbag</li>
                        <li id="MainContent_liHasBodyKit" class="{{ in_array("body_kit",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Body Kit</li>
                        <li id="MainContent_liHasDVD" class="{{ in_array("dvd",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">DVD</li>
                        <li id="MainContent_liHasGrillGuard" class="{{ in_array("grill_guard",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Grill Guard</li>
                        <li id="MainContent_liHasTurbo" class="{{ in_array("turbo",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">Turbo</li>
                        <li id="MainContent_liHas4WD" class="{{ in_array("4WD",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">4WD</li>
                        <li id="MainContent_liHas2WD" class="{{ in_array("2WD",$standard_features) ? 'icon-check' : 'icon-uncheck' }}">2WD</li>
                    </ul>
                </div>
            </div>
        </div>

        @include('site.partials.lead')

        <div class="row">
            <div class="col-md-12">
                <div class="detail-regis">
                    <span>* [Registration Year/month] is a registration date in Stock Country.</span><br>
                    <span>* [Manufacture Year/month] is provided by database provider.</span> Sikander
                    Corporation shall not be responsible for any loss, damages and troubles caused by this
                    information.<br>
                    You need to look up the Import Regulation of your country for this vehicle.<br>
                    The actual weight may differ from the above one.
                </div>
            </div>
        </div>

        <div class="row mb-30 ">
            <div class="col-md-4">
                <div class="how-get-profoma">
                    <div class="heading-profoma-red">How to get a profoma Inovice</div>
                    <div class="heading-profoma">To get profoma invoice, Please do the followins:</div>
                </div>
            </div>
            <div class="col-md-8 profoma-steps">
                <div class="col-md-3">

                    <div class="heading-step">Step 01</div>
                    <p>Fill out the required fields above and click the Inquiry button.</p>
                </div>
                <div class="col-md-3">

                    <div class="heading-step">Step 02</div>
                    <p>You will receive a quotation from Japness Auto Trade via email.</p>
                </div>
                <div class="col-md-3">

                    <div class="heading-step">Step 03</div>
                    <p>Reply to the email if you accept the quotation.</p>
                </div>
                <div class="col-md-3">

                    <div class="heading-step">Step 04</div>
                    <p>We will issue a Proforma Invoice once you completed the steps above.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    {{-- <script src="https://cdn.jsdelivr.net/combine/npm/jquery@3.3.1,npm/jquery-migrate@3.0.1" type="text/javascript">
    </script> --}}
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"
        integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut" crossorigin="anonymous">
    </script> -->
    <script src="{{ asset('web/js/jquery-3.6.4.min.js') }}"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"
        integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/15.0.0/js/intlTelInput.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/15.0.0/js/utils.js"></script>

    <script src="{{ asset('web/js/script.js') }}"></script>
    <script type="text/javascript">
        // Sys.WebForms.PageRequestManager.getInstance().add_pageLoaded(BindTel);
    </script>
    {{-- <!-- owl carousel -->
    <script src="{{ asset('web/js/carouselowl/owl.carousel.js') }}"></script>
    <script type="text/javascript" src="{{ asset('web/js/universal/custom.js') }}"></script> --}}


    <!-- Middle Content Close-------->

    <div class="container mt-50 footer-widget">
        <div class="row">

            <div class="row">
                @foreach (footerMakesList()->chunk(10) as $chunk)
                    <div class="col-md-2 col-xs-6">
                        <div class="widget-title">Cars by Make</div>
                        <ul>
                            @foreach ($chunk as $make)
                                <li><a href="{{url('listings?make='. $make->id)}}">{{ $make->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('page-scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const element = document.querySelector("#vechile-detail-page");
            if (element) {
                element.scrollIntoView({ behavior: "smooth" });
            }
        });
    </script>
@endpush
