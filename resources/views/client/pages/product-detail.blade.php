@extends('client.layouts.master-page')

@section('title', $product['name'])

@section('content')
    @include('client.partials.page-hero', [
        'title' => $product['name'],
    ])

    <section class="section-space">
        <div class="wrap-content product-detail-layout">
            <div class="product-gallery" data-gallery>
                <div class="product-gallery__main">
                    <img src="{{ asset(config('app.upload_url') . '/products/' . basename($product['image'])) }}" alt="{{ $product['name'] }}" data-gallery-main>
                </div>
                @if (count($product['productImages']))
                    <div class="product-gallery__thumbs">
                        <button type="button" data-gallery-thumb="{{ asset(config('app.upload_url') . '/products/' . basename($product['image'])) }}">
                            <img src="{{ asset(config('app.upload_url') . '/products/' . basename($product['image'])) }}" alt="{{ $product['name'] }}">
                        </button>
                        @foreach ($product['productImages'] as $productImage)
                            <button type="button" data-gallery-thumb="{{ asset(config('app.upload_url') . '/products/' . basename($productImage['image'])) }}">
                                <img src="{{ asset(config('app.upload_url') . '/products/' . basename($productImage['image'])) }}" alt="{{ $product['name'] }}">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="product-summary">
                <p class="section-eyebrow">{{ $product['category']['name'] }}</p>
                <h1>{{ $product['name'] }}</h1>
                <ul class="detail-attrs">
                    <li><span>Mã sản phẩm</span><strong>{{ $product['code'] }}</strong></li>
                    <li><span>Tình trạng</span><strong>Còn hàng</strong></li>
                    <li>
                        <span>Giá</span>
                        <div class="product-price">
                            @if ($product['price'] > 0)
                                @if (!empty($product['discount']) && (int) $product['discount'] > 0 && (int) $product['discount'] < (int) $product['price'])
                                    <strong>{{ number_format($product['discount'], 0, ',', '.') }}đ</strong>
                                    <del>{{ number_format($product['price'], 0, ',', '.') }}đ</del>
                                @else
                                    <strong>{{ number_format($product['price'], 0, ',', '.') }}đ</strong>
                                @endif
                            @else
                                <strong>Liên hệ</strong>
                            @endif
                        </div>
                    </li>
                </ul>
                <p>{{ $product['summary'] }}</p>
                @if ($product['price'] > 0)
                    <div class="quantity-control" data-quantity>
                        <button type="button" data-quantity-minus>-</button>
                        <input type="number" value="1" min="1" aria-label="Số lượng" readonly>
                        <button type="button" data-quantity-plus>+</button>
                    </div>

                    <div class="product-summary__actions">
                        <button
                            type="button"
                            data-add-cart
                            data-product-id="{{ $product['id'] ?? '' }}"
                            data-product-slug="{{ $product['slug'] }}"
                            data-product-name="{{ $product['name'] }}"
                            data-product-code="{{ $product['code'] ?? '' }}"
                            data-product-image="{{ asset(config('app.upload_url') . '/products/' . basename($product['image'])) }}"
                            data-product-price="{{ $product['price'] ?? 0 }}"
                            data-product-discount="{{ $product['discount'] ?? 0 }}">
                            <i class="bi bi-bag-plus"></i> Thêm vào giỏ
                        </button>
                        <button
                            type="button"
                            data-buy-now
                            data-checkout-url="{{ route('client.checkout') }}"
                            data-product-id="{{ $product['id'] ?? '' }}"
                            data-product-slug="{{ $product['slug'] }}"
                            data-product-name="{{ $product['name'] }}"
                            data-product-code="{{ $product['code'] ?? '' }}"
                            data-product-image="{{ asset(config('app.upload_url') . '/products/' . basename($product['image'])) }}"
                            data-product-price="{{ $product['price'] ?? 0 }}"
                            data-product-discount="{{ $product['discount'] ?? 0 }}">
                            <i class="bi bi-cart-check"></i> Mua ngay
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="section-space product-tabs">
        <div class="wrap-content">
            <div class="tab-buttons" role="tablist">
                <button class="active" type="button" data-tab-button="info">Thông tin sản phẩm</button>
                <button type="button" data-tab-button="specification">Thông số kỹ thuật</button>
            </div>
            <div class="tab-panel active" data-tab-panel="info">
                <div class="rich-text">
                    {!! $product['content'] !!}
                </div>
            </div>
            <div class="tab-panel" data-tab-panel="specification">
                @if (count($product['productDetails']))
                    <div class="specification-table-wrap">
                        <table class="specification-table">
                            <tbody>
                                @foreach ($product['productDetails'] as $detail)
                                    <tr>
                                        <td>{{ $detail['title'] ?? '—' }}</td>
                                        <td>{{ $detail['description'] ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="empty-state">Chưa có thông số kỹ thuật cho sản phẩm này.</p>
                @endif
            </div>
        </div>
    </section>

    @if (count($relatedProducts))
        <section class="section-space">
            <div class="wrap-content">
                <div class="section-heading">
                    <p class="section-eyebrow">Sản phẩm liên quan</p>
                    <h2>Có thể bạn cũng quan tâm</h2>
                </div>
                <div class="product-grid">
                    @foreach ($relatedProducts as $relatedProduct)
                        @include('client.partials.product-card', ['product' => $relatedProduct])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
