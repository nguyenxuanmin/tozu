<article class="product-card">
    <a class="product-card__image" href="{{ route('client.product_detail', $product['slug']) }}">
        <img src="{{ asset(config('app.upload_url') . '/products/' . basename($product['image'])) }}" alt="{{ $product['name'] }}">
    </a>
    <div class="product-card__body">
        <p class="product-card__category">{{ $product['category']['name'] }}</p>
        <h3><a href="{{ route('client.product_detail', $product['slug']) }}">{{ $product['name'] }}</a></h3>
        <p class="product-card__price">
            @if ($product['price'] > 0)
                @if (!empty($product['discount']) && (int) $product['discount'] > 0 && (int) $product['discount'] < (int) $product['price'])
                    <span>{{ number_format($product['discount'], 0, ',', '.') }}đ</span>
                    <del>{{ number_format($product['price'], 0, ',', '.') }}đ</del>
                @else
                    <span>{{ number_format($product['price'], 0, ',', '.') }}đ</span>
                @endif
            @else
                <span>Liên hệ</span>
            @endif
        </p>
        <div class="product-card__actions">
            <a href="{{ route('client.product_detail', $product['slug']) }}" aria-label="Xem chi tiết {{ $product['name'] }}">
                <i class="bi bi-eye"></i>
            </a>
            @if ($product['price'] > 0)
                <button
                    type="button"
                    data-add-cart
                    data-product-id="{{ $product['id'] ?? '' }}"
                    data-product-slug="{{ $product['slug'] }}"
                    data-product-name="{{ $product['name'] }}"
                    data-product-code="{{ $product['code'] ?? '' }}"
                    data-product-image="{{ asset(config('app.upload_url') . '/products/' . basename($product['image'])) }}"
                    data-product-price="{{ $product['price'] ?? 0 }}"
                    data-product-discount="{{ $product['discount'] ?? 0 }}"
                    aria-label="Thêm {{ $product['name'] }} vào giỏ">
                    <i class="bi bi-bag-plus"></i>
                </button>
            @endif
        </div>
    </div>
</article>
