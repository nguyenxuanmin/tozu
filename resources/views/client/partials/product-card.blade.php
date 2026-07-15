<article class="product-card">
    <a class="product-card__image" href="{{ route('client.product_detail', $product['slug']) }}">
        <img src="{{asset('storage/products/' . basename($product['image']))}}" alt="{{ $product['name'] }}">
    </a>
    <div class="product-card__body">
        <p class="product-card__category">{{ $product['category']['name'] }}</p>
        <h3><a href="{{ route('client.product_detail', $product['slug']) }}">{{ $product['name'] }}</a></h3>
        <p class="product-card__price">
            @if ($product['discount'] > 0)
                <span>{{ number_format($product['discount'], 0, ',', '.') }}đ</span>
                @if ($product['price'] > $product['discount'])
                    <del>{{ number_format($product['price'], 0, ',', '.') }}đ</del>
                @endif
            @else
                <span>Liên hệ</span>
            @endif
        </p>
        <div class="product-card__actions">
            <a href="{{ route('client.product_detail', $product['slug']) }}" aria-label="Xem chi tiết {{ $product['name'] }}">
                <i class="bi bi-eye"></i>
            </a>
            <button type="button" data-add-cart data-product-name="{{ $product['name'] }}" aria-label="Thêm {{ $product['name'] }} vào giỏ">
                <i class="bi bi-bag-plus"></i>
            </button>
        </div>
    </div>
</article>
