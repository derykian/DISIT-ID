@props(['slug', 'name', 'price', 'originalPrice' => '', 'image', 'category', 'soldOut' => false, 'promo' => false, 'description' => ''])

<div class="product-card {{ $soldOut ? 'sold-out-card' : '' }}" data-category="{{ $category }}">
    
    <!-- LABEL DISKON (HANYA MUNCUL JIKA PRODUK PROMO & STOK TERSEDIA) -->
    @if($promo && !$soldOut)
        <div style="position: absolute; top: 10px; right: 10px; background-color: #ff4757; color: #ffffff; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 4px; z-index: 5; letter-spacing: 0.5px;">
            {{ date('d') == date('m') ? 'DISKON 20%' : 'DISKON 15%' }}
        </div>
    @endif

    @if($soldOut)
        <div class="sold-out-overlay">
            <div class="sold-out-badge-circle">
                <span>STOK</span><span>HABIS</span>
            </div>
        </div>
    @endif

    <div class="product-image-slot">
        @if(!$soldOut)
            <a href="{{ route('detail', $slug) }}">
                <img src="{{ asset($image) }}" alt="{{ $name }}">
            </a>
        @else
            <img src="{{ asset($image) }}" alt="{{ $name }}">
        @endif
    </div>

    <div style="text-align: center; margin-top: 16px;">
        <div style="font-size: 13px; color: #ff4757; font-weight: 800; letter-spacing: 1px;">DISIT.ID</div>
        
        @if(!$soldOut)
            <a href="{{ route('detail', $slug) }}" style="text-decoration: none; color: #16161a; font-weight: 800; font-size: 17px; display: block; margin: 6px 0;">{{ $name }}</a>
        @else
            <div style="font-weight: 800; color: #16161a; font-size: 17px; display: block; margin: 6px 0;">{{ $name }}</div>
        @endif

        @if($description)
            <p style="font-size: 14px; color: #57606f; margin: 6px 8px 10px; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                {{ $description }}
            </p>
        @endif

        <!-- HARGA CORET & HARGA PROMO -->
        @if($promo && !$soldOut && $originalPrice)
            <div style="font-size: 13px; color: #a4b0be; text-decoration: line-through; margin-bottom: 2px;">
                {{ $originalPrice }}
            </div>
        @endif

        <div style="font-weight: 800; color: #ff4757; font-size: 17px;">{{ $price }}</div>
    </div>
</div>
