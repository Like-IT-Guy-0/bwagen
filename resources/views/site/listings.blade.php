@extends('layouts.web.app')

@section('content')
    @php
        $filterKeys = [
            'slug', 'make', 'model', 'yearfrom', 'yearto', 'steering', 'body',
            'min_mileage', 'max_mileage', 'min_price', 'max_price', 'keywords',
        ];
        $activeFilters = array_filter(request()->only($filterKeys), function ($value) {
            return $value !== null && $value !== '';
        });
        $hasFilters = count($activeFilters) > 0;
        $stocks->appends($activeFilters);
    @endphp

    <main class="bwl-page" id="vechile-detail-pages">
        <div class="bwl-container">
            <nav class="bwl-crumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <i class="fa fa-angle-right" aria-hidden="true"></i>
                <span>All cars</span>
            </nav>

            <div class="bwl-head">
                <div class="bwl-head-copy">
                    <p class="bwl-eyebrow"><i class="fa fa-car" aria-hidden="true"></i> Japan vehicle stock</p>
                    <h1>All cars</h1>
                    <p>Explore our latest arrivals and find the right vehicle for you.</p>
                </div>
                <div class="bwl-total">
                    <strong>{{ number_format($totalCount) }}</strong>
                    <span>{{ \Illuminate\Support\Str::plural('vehicle', $totalCount) }} found</span>
                </div>
            </div>

            @if ($hasFilters)
                <div class="bwl-filter-note">
                    <span><i class="fa fa-filter" aria-hidden="true"></i> Your search filters are active.</span>
                    <a href="{{ url('/listings') }}">Clear all filters</a>
                </div>
            @endif

            <div class="bwl-toolbar">
                <p>
                    @if ($stocks->count())
                        Showing <strong>{{ $stocks->firstItem() }}–{{ $stocks->lastItem() }}</strong>
                        of {{ number_format($totalCount) }}
                    @else
                        No vehicles to show
                    @endif
                </p>
                <span>Newest first <i class="fa fa-circle" aria-hidden="true"></i> Prices in USD</span>
            </div>

            @if ($stocks->count() == 0)
                <div class="bwl-empty">
                    <span class="bwl-empty-icon"><i class="fa fa-search" aria-hidden="true"></i></span>
                    <h2>No cars match your search</h2>
                    <p>Try removing a filter or browse the complete stock list.</p>
                    <a class="bwl-reset" href="{{ url('/listings') }}">View all cars</a>
                </div>
            @else
                <div class="bwl-grid">
                    @foreach ($stocks as $value)
                        @php
                            $carTitle = trim(($value->make->name ?? 'Unknown Make') . ' ' . ($value->model->name ?? 'Unknown Model'));
                            $refId = strtoupper(substr($value->id, 0, 6));
                            $engine = trim((string) $value->engine_stock);
                            $features = [];
                            if (!empty($value->standard_features)) {
                                $decodedFeatures = json_decode($value->standard_features, true);
                                if (is_array($decodedFeatures)) {
                                    $features = array_values(array_filter($decodedFeatures, function ($feature) {
                                        return is_string($feature) && trim($feature) !== '';
                                    }));
                                }
                            }
                            $visibleFeatures = array_slice($features, 0, 3);
                            $usdPrice = convertPriceToUsd($value->price);
                            $specs = array_values(array_filter([
                                ['Mileage', number_format($value->mileage) . ' km'],
                                $engine !== '' ? ['Engine', $engine . ' cc'] : null,
                                ['Transmission', $value->ftransmission->value ?? '—'],
                                ['Fuel', $value->ffuel->value ?? '—'],
                            ]));
                        @endphp

                        <article class="bwl-card">
                            <a class="bwl-media" href="{{ url('details/' . $value->id) }}">
                                <img src="{{ asset('uploads/stock/images/' . $value->title_image) }}"
                                    alt="{{ $carTitle }}" loading="lazy" width="640" height="480" />

                                @if ($value->fstock_action->value ?? '')
                                    <span class="bwl-badge">{{ strtoupper($value->fstock_action->value) }}</span>
                                @endif
                                <span class="bwl-ref">Ref. {{ $refId }}</span>
                            </a>

                            <div class="bwl-body">
                                <div class="bwl-title-row">
                                    <div>
                                        <p class="bwl-make">{{ strtoupper($value->make->name ?? 'Unknown make') }}</p>
                                        <h2 class="bwl-title">
                                            <a href="{{ url('details/' . $value->id) }}">
                                                {{ $value->model->name ?? 'Unknown model' }}
                                                <span>{{ $value->registration_year ?: 'N/A' }}</span>
                                            </a>
                                        </h2>
                                    </div>
                                    <span class="bwl-year">{{ $value->registration_year ?: 'N/A' }}</span>
                                </div>

                                <p class="bwl-location">
                                    <i class="fa fa-map-marker" aria-hidden="true"></i>
                                    {{ strtoupper($value->fcountry->value ?? 'Location not listed') }}
                                    <span aria-hidden="true">·</span>
                                    Chassis {{ $value->chassis_number ?: 'N/A' }}
                                </p>

                                <dl class="bwl-specs">
                                    @foreach ($specs as $spec)
                                        <div>
                                            <dt>{{ $spec[0] }}</dt>
                                            <dd>{{ $spec[1] }}</dd>
                                        </div>
                                    @endforeach
                                </dl>

                                @if ($visibleFeatures)
                                    <div class="bwl-features" aria-label="Selected features">
                                        @foreach ($visibleFeatures as $feature)
                                            <span>{{ getFeature($feature) }}</span>
                                        @endforeach
                                        @if (count($features) > 3)
                                            <span class="bwl-more">+{{ count($features) - 3 }}</span>
                                        @endif
                                    </div>
                                @endif

                                <div class="bwl-card-footer">
                                    <div class="bwl-price">
                                        <span>FOB price</span>
                                        <strong>
                                            <small>USD</small>
                                            {{ number_format($usdPrice) }}
                                        </strong>
                                    </div>
                                    <a class="bwl-view" href="{{ url('details/' . $value->id) }}">
                                        View details <i class="fa fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            @if ($stocks->hasPages())
                <nav class="bwl-pagination-wrap" aria-label="Listings pagination">
                    <ul class="pagination bwl-pagination">
                        <li class="{{ $stocks->onFirstPage() ? 'is-disabled' : '' }}">
                            @if ($stocks->onFirstPage())
                                <span aria-hidden="true">‹</span>
                            @else
                                <a href="{{ $stocks->previousPageUrl() }}" rel="prev" aria-label="Previous page">‹</a>
                            @endif
                        </li>

                        @foreach ($stocks->getUrlRange(1, $stocks->lastPage()) as $page => $url)
                            <li class="{{ $page == $stocks->currentPage() ? 'active' : '' }}">
                                <a href="{{ $url }}" @if ($page == $stocks->currentPage()) aria-current="page" @endif>
                                    {{ $page }}
                                </a>
                            </li>
                        @endforeach

                        <li class="{{ $stocks->hasMorePages() ? '' : 'is-disabled' }}">
                            @if ($stocks->hasMorePages())
                                <a href="{{ $stocks->nextPageUrl() }}" rel="next" aria-label="Next page">›</a>
                            @else
                                <span aria-hidden="true">›</span>
                            @endif
                        </li>
                    </ul>
                </nav>
            @endif
        </div>
    </main>

    @include('site.partials._vehicle-recommendations')
@endsection

@push('page-scripts')
    <script>
        function landOnListings() {
            var element = document.querySelector('#vechile-detail-pages');
            if (!element) {
                return;
            }

            var nav = document.querySelector('#trueHeader');
            var navHeight = nav ? nav.getBoundingClientRect().height : 0;
            var targetTop = element.getBoundingClientRect().top + window.scrollY;
            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            window.scrollTo({
                top: Math.max(0, targetTop - navHeight - 18),
                behavior: reduceMotion ? 'auto' : 'smooth'
            });
        }

        function scheduleListingsLanding() {
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(function () {
                    requestAnimationFrame(landOnListings);
                });
            } else {
                requestAnimationFrame(landOnListings);
            }
        }

        if (document.readyState === 'complete') {
            scheduleListingsLanding();
        } else {
            window.addEventListener('load', scheduleListingsLanding, { once: true });
        }
    </script>
@endpush
