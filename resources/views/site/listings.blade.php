@extends('layouts.web.app')

@section('content')
    <div class="container mt-50">
        <div class="row">
            <div class="col-md-12" style="display: none !important;">
                <div class="sidebar-heading">Search Filter</div>
                <div class="sidebar-from-box">
                    <div class="col-md-4 col-xs-12">
                        <input name="ctl00$MainContent$txtSearch" type="text" value="Ref ID, Chassis No., or Any Keywords"
                            maxlength="50" id="MainContent_txtSearch" class="form-control-KI"
                            onfocus="resetBox(this, &#39;Ref ID, Chassis No., or Any Keywords&#39;)"
                            onfocusout="resetBox2(this, &#39;Ref ID, Chassis No., or Any Keywords&#39;)" />


                    </div>
                    <div class="col-md-4 col-xs-6">
                        <select name="ctl00$MainContent$ddlMake"
                            onchange="javascript:setTimeout(&#39;__doPostBack(\&#39;ctl00$MainContent$ddlMake\&#39;,\&#39;\&#39;)&#39;, 0)"
                            id="MainContent_ddlMake" class="form-control-KI">
                            <option selected="selected" value="-1">Make</option>
                            <option value="1">TOYOTA ( 959 )</option>
                            <option value="2">NISSAN ( 67 )</option>
                            <option value="3">HONDA ( 21 )</option>
                            <option value="4">SUZUKI ( 13 )</option>
                            <option value="5">DAIHATSU ( 3 )</option>
                            <option value="6">ISUZU ( 41 )</option>
                            <option value="7">HINO ( 9 )</option>
                            <option value="8">MITSUBISHI ( 112 )</option>
                            <option value="9">SUBARU ( 14 )</option>
                            <option value="10">MAZDA ( 13 )</option>
                            <option value="11">BMW ( 16 )</option>
                            <option value="13">LAND ROVER ( 2 )</option>
                            <option value="14">MERCEDES BENZ ( 18 )</option>
                            <option value="16">LEXUS ( 4 )</option>
                            <option value="18">JEEP ( 1 )</option>
                            <option value="19">VOLKSWAGEN ( 8 )</option>
                            <option value="21">AUDI ( 11 )</option>
                            <option value="22">CADILLAC ( 2 )</option>
                            <option value="23">ROVER ( 1 )</option>
                            <option value="29">VOLVO ( 4 )</option>
                            <option value="30">FORD ( 34 )</option>
                            <option value="35">CHEVROLET ( 2 )</option>
                            <option value="66">OTHERS ( 2 )</option>

                        </select>

                    </div>
                    <div class="col-md-4 col-xs-6">

                        <select name="ctl00$MainContent$ddlModel"
                            onchange="javascript:setTimeout(&#39;__doPostBack(\&#39;ctl00$MainContent$ddlModel\&#39;,\&#39;\&#39;)&#39;, 0)"
                            id="MainContent_ddlModel" class="form-control-KI">
                            <option selected="selected" value="-1">Model</option>

                        </select>
                    </div>
                    <div class="col-md-4 col-xs-6">
                        <select name="ctl00$MainContent$ddlPackage" id="MainContent_ddlPackage" class="form-control-KI">
                            <option selected="selected" value="-1">Package</option>

                        </select>
                    </div>
                    <div class="col-md-2 col-xs-6">
                        <select name="ctl00$MainContent$ddlYearFrom" id="MainContent_ddlYearFrom" class="form-control-KI">
                            <option selected="selected" value="-1">Year From</option>
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                            <option value="2022">2022</option>
                            <option value="2021">2021</option>
                            <option value="2020">2020</option>
                            <option value="2019">2019</option>
                            <option value="2018">2018</option>
                            <option value="2017">2017</option>
                            <option value="2016">2016</option>
                            <option value="2015">2015</option>
                            <option value="2014">2014</option>
                            <option value="2013">2013</option>
                            <option value="2012">2012</option>
                            <option value="2011">2011</option>
                            <option value="2010">2010</option>
                            <option value="2009">2009</option>
                            <option value="2008">2008</option>
                            <option value="2007">2007</option>
                            <option value="2006">2006</option>
                            <option value="2005">2005</option>
                            <option value="2004">2004</option>
                            <option value="2003">2003</option>
                            <option value="2002">2002</option>
                            <option value="2001">2001</option>
                            <option value="2000">2000</option>
                            <option value="1999">1999</option>
                            <option value="1998">1998</option>
                            <option value="1997">1997</option>
                            <option value="1996">1996</option>
                            <option value="1995">1995</option>
                            <option value="1994">1994</option>
                            <option value="1993">1993</option>
                            <option value="1992">1992</option>
                            <option value="1991">1991</option>
                            <option value="1990">1990</option>
                            <option value="1989">1989</option>
                            <option value="1988">1988</option>
                            <option value="1987">1987</option>
                            <option value="1986">1986</option>
                            <option value="1985">1985</option>
                            <option value="1984">1984</option>
                            <option value="1983">1983</option>
                            <option value="1982">1982</option>
                            <option value="1981">1981</option>
                            <option value="1980">1980</option>

                        </select>
                    </div>
                    <div class="col-md-2 col-xs-6">
                        <select name="ctl00$MainContent$ddlYearTo" id="MainContent_ddlYearTo" class="form-control-KI">
                            <option selected="selected" value="-1">Year To</option>
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                            <option value="2022">2022</option>
                            <option value="2021">2021</option>
                            <option value="2020">2020</option>
                            <option value="2019">2019</option>
                            <option value="2018">2018</option>
                            <option value="2017">2017</option>
                            <option value="2016">2016</option>
                            <option value="2015">2015</option>
                            <option value="2014">2014</option>
                            <option value="2013">2013</option>
                            <option value="2012">2012</option>
                            <option value="2011">2011</option>
                            <option value="2010">2010</option>
                            <option value="2009">2009</option>
                            <option value="2008">2008</option>
                            <option value="2007">2007</option>
                            <option value="2006">2006</option>
                            <option value="2005">2005</option>
                            <option value="2004">2004</option>
                            <option value="2003">2003</option>
                            <option value="2002">2002</option>
                            <option value="2001">2001</option>
                            <option value="2000">2000</option>
                            <option value="1999">1999</option>
                            <option value="1998">1998</option>
                            <option value="1997">1997</option>
                            <option value="1996">1996</option>
                            <option value="1995">1995</option>
                            <option value="1994">1994</option>
                            <option value="1993">1993</option>
                            <option value="1992">1992</option>
                            <option value="1991">1991</option>
                            <option value="1990">1990</option>
                            <option value="1989">1989</option>
                            <option value="1988">1988</option>
                            <option value="1987">1987</option>
                            <option value="1986">1986</option>
                            <option value="1985">1985</option>
                            <option value="1984">1984</option>
                            <option value="1983">1983</option>
                            <option value="1982">1982</option>
                            <option value="1981">1981</option>
                            <option value="1980">1980</option>

                        </select>
                    </div>
                    <div class="col-md-2 col-xs-6">
                        <select name="ctl00$MainContent$ddlMinPrice" id="MainContent_ddlMinPrice"
                            class="form-control-KI">
                            <option value="-1">Price From</option>
                            <option value="5000">$ 5000</option>
                            <option value="10000">$ 10000</option>
                            <option value="15000">$ 15000</option>
                            <option value="20000">$ 20000</option>
                            <option value="25000">$ 25000</option>
                            <option value="30000">$ 30000</option>
                            <option value="35000">$ 35000</option>
                            <option value="40000">$ 40000</option>
                            <option value="45000">$ 45000</option>
                            <option value="50000">$ 50000</option>

                        </select>
                    </div>
                    <div class="col-md-2 col-xs-6">
                        <select name="ctl00$MainContent$ddlMaxPrice" id="MainContent_ddlMaxPrice"
                            class="form-control-KI">
                            <option value="-1">Price To</option>
                            <option value="5000">$ 5000</option>
                            <option value="10000">$ 10000</option>
                            <option value="15000">$ 15000</option>
                            <option value="20000">$ 20000</option>
                            <option value="25000">$ 25000</option>
                            <option value="30000">$ 30000</option>
                            <option value="35000">$ 35000</option>
                            <option value="40000">$ 40000</option>
                            <option value="45000">$ 45000</option>
                            <option value="50000">$ 50000</option>

                        </select>
                    </div>
                    <div class="col-md-2 col-xs-6">


                        <select name="ctl00$MainContent$ddlMinEngine" id="MainContent_ddlMinEngine"
                            class="form-control-KI">
                            <option selected="selected" value="-1">Min Mileage</option>
                            <option value="700">700cc</option>
                            <option value="1000">1000cc</option>
                            <option value="1500">1500cc</option>
                            <option value="1800">1800cc</option>
                            <option value="2000">2000cc</option>
                            <option value="2500">2500cc</option>
                            <option value="3000">3000cc</option>
                            <option value="4000">4000cc</option>

                        </select>

                    </div>
                    <div class="col-md-2 col-xs-6">
                        <select name="ctl00$MainContent$ddlMaxEngine" id="MainContent_ddlMaxEngine"
                            class="form-control-KI">
                            <option selected="selected" value="-1">Max Mileage</option>
                            <option value="700">700cc</option>
                            <option value="1000">1000cc</option>
                            <option value="1500">1500cc</option>
                            <option value="1800">1800cc</option>
                            <option value="2000">2000cc</option>
                            <option value="2500">2500cc</option>
                            <option value="3000">3000cc</option>
                            <option value="4000">4000cc</option>

                        </select>
                    </div>
                    <div class="col-md-4 col-xs-6">
                        <select name="ctl00$MainContent$ddlTransmission" id="MainContent_ddlTransmission"
                            class="form-control-KI">
                            <option value="-1">Transmission</option>
                            <option value="1">Automatic</option>
                            <option value="2">Cvt</option>
                            <option value="3">Dct</option>
                            <option value="4">Manual</option>
                            <option value="5">Semi Automatic</option>
                            <option value="6">Sport At</option>
                            <option value="7">Unspecified</option>

                        </select>
                    </div>
                    <div class="col-md-4 col-xs-6">
                        <select name="ctl00$MainContent$ddlSteering" id="MainContent_ddlSteering"
                            class="form-control-KI">
                            <option selected="selected" value="-1">Steering</option>
                            <option value="2">Left</option>
                            <option value="3">None</option>
                            <option value="1">Right</option>

                        </select>
                    </div>
                    <div class="col-md-4 col-xs-6">
                        <select name="ctl00$MainContent$ddlFuel" id="MainContent_ddlFuel" class="form-control-KI">
                            <option value="-1">Fuel</option>
                            <option value="1">Diesel</option>
                            <option value="4">EV</option>
                            <option value="3">Hybrid</option>
                            <option value="2">Petrol</option>

                        </select>
                    </div>
                    <div class="col-md-4 col-xs-6">
                        <select name="ctl00$MainContent$ddlColor" id="MainContent_ddlColor" class="form-control-KI">
                            <option value="-1">Color</option>
                            <option value="1">Beige</option>
                            <option value="2">Black</option>
                            <option value="3">Blue</option>
                            <option value="31">Blue Grey</option>
                            <option value="35">Bornze</option>
                            <option value="18">Bronze</option>
                            <option value="4">Brown</option>
                            <option value="20">Dark Blue</option>
                            <option value="33">Dark Gray</option>
                            <option value="16">Dark Grey</option>
                            <option value="30">Exteriorcolor</option>
                            <option value="5">Gold</option>
                            <option value="34">Golden Grey</option>
                            <option value="6">Gray</option>
                            <option value="7">Green</option>
                            <option value="29">Grey</option>
                            <option value="17">Gunmetal</option>
                            <option value="25">Light Blue</option>
                            <option value="8">Maroon</option>
                            <option value="22">Navy Blue</option>
                            <option value="32">Orange</option>
                            <option value="19">Other</option>
                            <option value="9">Pearl</option>
                            <option value="23">Pearl 2</option>
                            <option value="24">Pearl White</option>
                            <option value="10">Pink</option>
                            <option value="11">Purple</option>
                            <option value="12">Red</option>
                            <option value="28">Rose</option>
                            <option value="13">Silver</option>
                            <option value="14">White</option>
                            <option value="27">White 2</option>
                            <option value="21">Wine</option>
                            <option value="26">Wine Red</option>
                            <option value="15">Yellow</option>

                        </select>
                    </div>
                    <div class="col-md-6 col-xs-6">
                        <a onclick="javascript:ShowProgress();" id="MainContent_lbSearch" class="KI-btn"
                            href="javascript:__doPostBack(&#39;ctl00$MainContent$lbSearch&#39;,&#39;&#39;)">Search</a>

                    </div>

                </div>
            </div>
        </div>

        <div class="container mt-20" id="vechile-detail-pages">
            <div class="row">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-12">
                            <p class="search-result ">Total Results ({{ $totalCount }})</p>
                        </div>
                    </div>
                </div>

                @if (count($stocks) == 0)
                    <div class="col-md-12 center support-box">
                        <img class="text-center" src="{{ asset('web/img/searching.png') }}" alt="No Data Found" style="width: 300px;margin-left: 38%;">
                        <h1 class="heading-gray-large ">No Data Found</h1>
                    </div>
                @endif

                @foreach ($stocks as $key => $value)
                    <div class="col-md-12">
                        <div class=" list-list">
                            <div class="col-md-3 center-text ">
                                <div class="imag-box">
                                    <img src="{{ asset('uploads/stock/images/' . $value->title_image) }}"
                                        alt="{{ $value->title_image }}">
                                </div>

                                <a href="{{ url('details/' . $value->id) }}" class=" KI-btn btn-fullwith">Inquiry</a>
                            </div>


                            <div class="col-md-9">
                                <div class="name">{{ $value->make->name ?? 'Unknown Make' }}
                                    {{ $value->model->name ?? 'Unknown Model' }} {{ $value->registration_year ?? 'N/A' }}
                                </div>
                                <div class="cif">KI # <a
                                        href="{{ url('details/' . $value->id) }}">{{ $value->make->name ?? 'Unknown Make' }}</a>
                                </div>
                                <div class=" detail-lists mt-10">
                                    <div class="col-md-4">
                                        <div class="col-md-6 col-xs-6 color"><strong>Year</strong></div>
                                        <div class="col-md-6 col-xs-6">{{ $value->registration_year ?? 'N/A' }}</div>
                                        <div class="col-md-6 col-xs-6 color"><strong>Transmission</strong></div>
                                        <div class="col-md-6 col-xs-6">{{ $value->ftransmission->value ?? 'N/A' }}</div>
                                        <div class="col-md-6 col-xs-6 color"><strong>Chassis #</strong></div>
                                        <div class="col-md-6 col-xs-6">{{ $value->chassis_number ?? 'N/A' }}</div>
                                        <div class="col-md-6 col-xs-6 color"><strong>Steering</strong></div>
                                        <div class="col-md-6 col-xs-6">{{ $value->fsteering->value ?? 'N/A' }}</div>
                                        <div class="col-md-6 col-xs-6 color"><strong>Fuel</strong></div>
                                        <div class="col-md-6 col-xs-6">{{ $value->ffuel->value ?? 'N/A' }}</div>
                                        <div class="col-md-6 col-xs-6 color"><strong>Seats</strong></div>
                                        <div class="col-md-6 col-xs-6">{{ $value->seats ?? 'N/A' }}</div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="col-md-6 col-xs-6 color"><strong>Engine</strong></div>
                                        <div class="col-md-6 col-xs-6">{{ $value->engine_stock ?? 'N/A' }} cc</div>
                                        <div class="col-md-6 col-xs-6 color"><strong>Mileage</strong></div>
                                        <div class="col-md-6 col-xs-6">{{ $value->mileage ?? 'N/A' }} km </div>

                                        <div class="col-md-6 col-xs-6 color"><strong>Weight(kg)</strong></div>
                                        {{-- <div class="col-md-6 col-xs-6">{{ $value->weight ?? 'N/A' }}</div> --}}
                                        <div class="col-md-6 col-xs-6">{{ '-' }}</div>
                                        <div class="col-md-6 col-xs-6 color"><strong>Color</strong></div>
                                        <div class="col-md-6 col-xs-6">{{ $value->fcolor->value ?? 'N/A' }}</div>
                                        <div class="col-md-6 col-xs-6 color"><strong>Drive</strong></div>
                                        <div class="col-md-6 col-xs-6">{{ $value->fdrive->value ?? 'N/A' }}</div>
                                        <div class="col-md-6 col-xs-6 color"><strong>Location</strong></div>
                                        <div class="col-md-6 col-xs-6">{{ $value->fcountry->value ?? 'N/A' }}</div>
                                    </div>
                                </div>

                                <div class="features">
                                    @php
                                        $standard_features = isset($value->standard_features)
                                            ? (object) explode(',', json_encode($value->standard_features))
                                            : [];
                                    @endphp

                                    @foreach ($standard_features as $feature)
                                        <label
                                            style="position: relative;bottom: 20px;background: #eff1a1;color: #000000;padding: 5px;border-radius: 9px;font-size: 13px;font-weight: 700;">{{ getFeature(preg_replace('/[\\\\"\]\[]/', '', strtolower($feature))) }}</label>
                                    @endforeach
                                </div>
                            </div>
                            <br>
                            <div class="col-md-9">

                            </div>
                            <br>
                            <div class="col-md-9">
                                <div class="price">Price: {{ config('global.amount_currency') }}
                                    {{ 'FOB(' . number_format($value->price) . ')' }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="col-md-12 content-right">
                    <div class="pagination content-right" style="display: block;width: 100%;">
                        @if($stocks->hasPages())
                            <ul class="pagination content-right" style="display: content;width: 100%;float: right;">
                                {{-- Previous Page Link --}}
                                @if ($stocks->onFirstPage())
                                    <li><a href="#" rel="prev">«</a></li>
                                @else
                                    <li><a href="{{ $stocks->previousPageUrl() . '&' . http_build_query(request()->except('page')) }}" rel="prev">«</a></li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach ($stocks->getUrlRange(1, $stocks->lastPage()) as $page => $url)
                                    @if ($page == $stocks->currentPage())
                                        <li class="active"><a class="KI-btn text-white" href="{{ $url . '&' . http_build_query(request()->except('page')) }}">{{ $page }}</a></li>
                                    @else
                                        <li><a href="{{ $url . '&' . http_build_query(request()->except('page')) }}">{{ $page }}</a></li>
                                    @endif
                                @endforeach

                                {{-- Next Page Link --}}
                                @if ($stocks->hasMorePages())
                                    <li><a href="{{ $stocks->nextPageUrl() . '&' . http_build_query(request()->except('page')) }}" rel="next">»</a></li>
                                @else
                                    <li><a href="#">»</a></li>
                                @endif
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('page-scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const element = document.querySelector("#vechile-detail-pages");
            if (element) {
                element.scrollIntoView({
                    behavior: "smooth"
                });
            }
        });
    </script>
@endpush
