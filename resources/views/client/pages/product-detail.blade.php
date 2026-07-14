@extends('client.layouts.master-page')

@section('title', $product['name'])

@section('content')
    @include('client.partials.page-hero', [
        'title' => $product['name'],
        'description' => $product['category'],
    ])

    <section class="section-space">
        <div class="wrap-content product-detail-layout">
            <div class="product-gallery" data-gallery>
                <div class="product-gallery__main">
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" data-gallery-main>
                </div>
                <div class="product-gallery__thumbs">
                    @foreach ($product['gallery'] as $image)
                        <button type="button" data-gallery-thumb="{{ $image }}">
                            <img src="{{ $image }}" alt="{{ $product['name'] }}">
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="product-summary">
                <p class="section-eyebrow">{{ $product['category'] }}</p>
                <h1>{{ $product['name'] }}</h1>
                <ul class="detail-attrs">
                    <li><span>Mã sản phẩm</span><strong>{{ $product['code'] }}</strong></li>
                    <li><span>Tình trạng</span><strong>Còn hàng</strong></li>
                    <li>
                        <span>Giá</span>
                        <strong>
                            @if ($product['price'] > 0)
                                {{ number_format($product['price'], 0, ',', '.') }}đ
                            @else
                                Liên hệ
                            @endif
                        </strong>
                    </li>
                </ul>
                <p>{{ $product['summary'] }}</p>

                <div class="quantity-control" data-quantity>
                    <button type="button" data-quantity-minus>-</button>
                    <input type="number" value="1" min="1" aria-label="Số lượng">
                    <button type="button" data-quantity-plus>+</button>
                </div>

                <div class="product-summary__actions">
                    <button type="button" data-add-cart data-product-name="{{ $product['name'] }}"><i class="bi bi-bag-plus"></i> Thêm vào giỏ</button>
                    <a href="{{ route('client.checkout') }}"><i class="bi bi-cart-check"></i> Mua ngay</a>
                </div>

                <form class="inline-consult-form" data-consult-form>
                    <input type="tel" placeholder="Để lại số điện thoại tư vấn miễn phí" required>
                    <button type="submit">Gửi</button>
                </form>
            </div>
        </div>
    </section>

    <section class="section-space product-tabs">
        <div class="wrap-content">
            <div class="tab-buttons" role="tablist">
                <button class="active" type="button" data-tab-button="info">Thông tin sản phẩm</button>
                <button type="button" data-tab-button="comment">Bình luận</button>
            </div>
            <div class="tab-panel active" data-tab-panel="info">
                <div class="rich-text">
                    <p>{{ $product['summary'] }}</p>
                    <p>Sản phẩm phù hợp cho các công trình cần vẻ ngoài sạch, bền, dễ phối với mặt đá và hệ tủ bếp hiện đại. Khi triển khai dữ liệu thật, phần này sẽ lấy từ nội dung sản phẩm trong admin.</p>
                </div>
            </div>
            <div class="tab-panel" data-tab-panel="comment">
                <p class="empty-state">Khu vực bình luận đang chờ tích hợp hệ thống đánh giá.</p>
            </div>
        </div>
    </section>

    <section class="section-space">
        <div class="wrap-content">
            <div class="section-heading">
                <p class="section-eyebrow">Sản phẩm liên quan</p>
                <h2>Có thể bạn cũng quan tâm</h2>
            </div>
            <div class="product-grid">
                @foreach (array_slice($relatedProducts, 0, 4) as $relatedProduct)
                    @include('client.partials.product-card', ['product' => $relatedProduct])
                @endforeach
            </div>
        </div>
    </section>
@endsection
