@extends('layouts.web.app')

@section('content')
    <section class="gray-bg">
        <div class="container">
            {{-- New Deals --}}
            @include('site.partials.deals', ['deals' => $new_deals, 'deals_slug' => 'new_deals'])

            {{-- Best Deals --}}
            @include('site.partials.deals', ['deals' => $best_deals, 'deals_slug' => 'best_deals'])

            {{-- Discounts --}}
            @include('site.partials.deals', ['deals' => $discounts, 'deals_slug' => 'discounts'])

            {{-- New Arrivals --}}
            @include('site.partials.deals', ['deals' => $new_arrivals, 'deals_slug' => 'new_arrivals'])
        </div>
    </section>

    @if (count($bodies) > 0)
        <section>
            <div class="container mt-30">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="heading-large mt-30">Browse By Body Style</h2>
                    </div>

                    {{-- <div class="col-md-2"></div> --}}

                    <div class="col-md-9 body-type mt-30">
                        <div class="row" style="float: left !important; width:100%;">
                            @foreach ($bodies as $index => $body)
                                {{-- Start a new row for every 4 items --}}
                                @if ($index % 4 == 0)
                                    <div class="row" style="float: left !important; width:100%;">
                                @endif

                                <div class="col-md-3">
                                    <a href="{{ url('listings?body=' . $body->id) }}">
                                        <img src="{{ asset('web/img/bodies/' . $body->image . '.jpg') }}"
                                            alt="{{ $body->body }}" />
                                        <p>{{ ucwords($body->body) . ' (' . $body->count . ')' }}</p>
                                    </a>
                                </div>

                                {{-- Close the row after every 4 items or at the last item --}}
                                @if (($index + 1) % 4 == 0 || $loop->last)
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="col-md-3">
                        <a href="{{ url('/listings') }}">
                            <img src="{{ asset('web/img/banner-v01.jpg') }}"  class="img-responsive" alt="banner" style="width: 100%" />
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if (count($makes) > 0)
        <section>
            <div class="container mt-30">
                <div class="row">

                    <div class="col-md-12">
                        <h2 class="heading-large mt-30">BROWSE BY CAR BRAND</h2>
                    </div>

                    <div class="col-md-2"></div>
                    <div class="col-md-10 popular-brands mt-20">
                        @foreach ($makes->chunk(5) as $chunk)
                            <div class="row">
                                @foreach ($chunk as $value)
                                    <div class="col-md-2 mb-2" style="height: 170px;margin-bottom: 2%;">
                                        <a target="_blank" href="{{ url('listings?make=' . $value->id) }}"
                                            style="height: 170px;position: relative;">
                                            <img src="{{ asset('uploads/make/images/' . $value->logo) }}"
                                                alt="{{ $value->logo }}" />
                                            <p
                                                style="width: 100%;text-align: center;bottom: 5%;position: absolute;left: 0;right: 0;">
                                                {{ strtoupper($value->name) }}
                                                <span>{{ number_format($value->stocks()->count()) }}</span>
                                            </p>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                            <br>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if (count($popularStocks) > 0)
        <section class="gray-bg">
            <div class="container">
                <div class="row">
                    <h2 class="heading-large mt-30">{{ ucwords('BROWSE BY POPULAR MODELS') }}</h2>

                    @foreach ($popularStocks->chunk(4) as $chunk)
                        <div class="row" style="display: contents"> <!-- Add a new row for each chunk -->
                            {{-- <div class="col-md-1"></div> --}}
                            @foreach ($chunk as $value)
                                <div class="col-md-3">
                                    <div class="list-grid">
                                        <a href="{{ url('details/' . $value->id) }}">
                                            <div class="imag-box">
                                                <img src="{{ asset('uploads/stock/images/' . $value->title_image) }}"
                                                    alt="{{ $value->title_image }}">
                                            </div>
                                        </a>
                                        <div class="name">{{ $value->make->name ?? 'Unknown Make' }} {{ $value->model->name ?? 'Unknown Model' }}</div>
                                        <div class="price">{{ config('global.amount_currency') }} {{ number_format($value->price) }}</div>
                                        <div class="detail">{{ $value->registration_year ?? 'N/A' }} | {{ $value->mileage ?? 'N/A' }} km | {{ $value->engine_stock ?? 'N/A' }} cc</div>
                                    </div>
                                </div>
                            @endforeach
                            {{-- <div class="col-md-1"></div> --}}
                        </div>
                    @endforeach
                </div>

                <div class="row mt-10">
                    <div class="col-md-12 center-box">
                        <a href="{{ route('listings') }}" class="KI-btn">Browse More <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- @if (count($models) > 0)
        <section>
            <div class="container mt-30">
                <div class="row">

                    <div class="col-md-12">
                        <h2 class="heading-large mt-30">BROWSE BY POPULAR MODELS</h2>
                    </div>

                    <div class="col-md-1"></div>
                    <div class="col-md-10 popular-brands mt-20">
                        @foreach ($models->chunk(6) as $chunk)
                            <div class="row">
                                @foreach ($chunk as $value)
                                    <div class="col-md-2 mb-2" style="height: 170px;margin-bottom: 2%;">
                                        <a target="_blank" href="{{ url('listings?model=' . $value->id) }}"
                                            style="height: 170px;position: relative;">
                                            <img src="{{ asset('web/img/models/model.png') }}" alt="model.png" />
                                            <p
                                                style="width: 100%;text-align: center;bottom: 5%;position: absolute;left: 0;right: 0;">
                                                {{ strtoupper($value->name) }}
                                                <span>{{ number_format($value->stocks()->count()) }}</span>
                                            </p>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                            <br>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif --}}
@endsection
