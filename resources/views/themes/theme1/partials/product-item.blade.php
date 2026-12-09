@if($product)
@php
    $thumb = $product->main_image ? asset($product->main_image) : asset('images/no-image.jpg');
    $isSale = floatval($product->regular_price) > 0 && floatval($product->sale_price) < floatval($product->regular_price);
    $stock = $product->total_stock ?? 0;
    $currencySign = $settings->currency_symbol ?? '৳';
@endphp
<div class="prod-card">
    {{-- Sale Badge / Out of Stock Badge --}}
    @if ($isSale)
        <span class="prod-badge s">Sale</span>
    @elseif($stock <= 0)
        <span class="prod-badge" style="background:#4b5563;">Stock Out</span>
    @endif

    {{-- Product Thumbnail with Dynamic Link --}}
    <a href="{{ route('product.show', $product->slug) }}">
        <div class="prod-thumb">
            <img src="{{ $thumb }}" alt="{{ $product->name }}" loading="lazy">
        </div>
    </a>

    <div class="prod-body">
        <div class="prod-info">
            {{-- Product Name with Dynamic Link --}}
            <a href="{{ route('product.show', $product->slug) }}">
                <div class="prod-name">
                    {{ $product->name }}
                </div>
            </a>

            {{-- Price Section --}}
            <div class="prod-price">
                @if ($isSale)
                    {{ number_format($product->sale_price, 2) }}
                    <span style="font-size:.7em; margin-left:2px;">{{ $currencySign }}</span>
                    <span class="old-price" style="text-decoration: line-through; font-size: 0.8em; color: #999; margin-left: 8px;">
                        {{ number_format($product->regular_price, 2) }}
                    </span>
                @else
                    {{ number_format($product->sale_price, 2) }}
                    <span style="font-size:.7em; margin-left:2px;">{{ $currencySign }}</span>
                @endif
            </div>
        </div>

        {{-- Action Button --}}
        <button class="btn-sel buy_now" type="button"
            data-id="{{ $product->id }}"
            data-stock="{{ $stock }}"
            data-slug="{{ $product->slug }}"
            data-name="{{ $product->name }}"
            data-price="{{ $product->sale_price }}"
            data-has_variant="{{ $product->has_variant ? 'true' : 'false' }}"
            @if($stock <= 0) disabled style="opacity:0.6;cursor:not-allowed;" @endif
        >
            @if($stock > 0)
                {{ $product->has_variant ? '+ Select Options' : 'অর্ডার করুন' }}
            @else
                স্টক শেষ
            @endif
        </button>
    </div>
</div>
@endif
