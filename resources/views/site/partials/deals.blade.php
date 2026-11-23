@php
    $stocks = $deals ? $deals->getStocks() : null; // Check if $deals is null
@endphp

@if ($stocks !== null && isset($deals->name))
    @if (count($stocks) == 0)
        {{-- Skip rendering if no stocks are available --}}
    @else
        <div class="row">
            <h2 class="heading-large mt-30">{{ ucwords($deals->name) }}</h2>

            @foreach ($stocks as $key => $value)
                <div class="col-md-3 col-sm-4 col-xs-12">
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
        </div>

        <div class="row mt-10">
            <div class="col-md-12 center-box">
                <a href="{{ route('listings', ['slug' => $deals_slug]) }}" class="KI-btn">Browse More <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    @endif
@endif
