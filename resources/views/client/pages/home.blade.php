@extends('client.layouts.master-page')

@section('title', 'Trang chủ')

@section('content')
    <section class="hero-slider" data-slider>
        @foreach ($sliders as $index => $slider)
            <article class="hero-slide {{ $index === 0 ? 'is-active' : '' }}">
                <img src="{{ $slider['image'] }}" alt="{{ $slider['title'] }}">
                <div class="hero-slide__content">
                    <p>Thiết bị bếp - phòng tắm cao cấp</p>
                    <h1>{{ $slider['title'] }}</h1>
                    <span>{{ $slider['subtitle'] }}</span>
                    <a href="{{ route('client.products') }}">Xem sản phẩm</a>
                </div>
            </article>
        @endforeach
        <div class="hero-slider__controls">
            <button type="button" data-slider-prev aria-label="Slide trước"><i class="bi bi-arrow-left"></i></button>
            <button type="button" data-slider-next aria-label="Slide sau"><i class="bi bi-arrow-right"></i></button>
        </div>
    </section>

    <section class="home-intro section-space">
        <div class="wrap-content intro-grid">
            <div>
                <p class="section-eyebrow">Giới thiệu</p>
                <h2>Không gian bếp đẹp bắt đầu từ những chi tiết dùng mỗi ngày.</h2>
            </div>
            <div>
                <p>Chúng tôi xây dựng giao diện theo phong cách template gốc: sang, rõ, nhiều khoảng thở và nhấn bằng sắc đỏ trầm. Các khu vực sản phẩm, tư vấn, tin tức và đặt hàng được tổ chức lại để dễ dùng hơn trên mọi thiết bị.</p>
                <a class="text-link" href="{{ route('client.about') }}">Tìm hiểu thêm <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <section class="category-strip">
        <div class="wrap-content category-grid">
            @foreach ($categories as $category)
                <a href="{{ route('client.products', ['category' => $category['slug']]) }}">
                    <span>{{ $category['name'] }}</span>
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            @endforeach
        </div>
    </section>

    <section class="section-space">
        <div class="wrap-content">
            <div class="section-heading">
                <p class="section-eyebrow">Danh mục sản phẩm</p>
                <h2>Sản phẩm mới cập nhật</h2>
                <a href="{{ route('client.products') }}">Xem tất cả</a>
            </div>
            <div class="product-grid">
                @foreach ($products as $product)
                    @include('client.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

    <section class="featured-band section-space">
        <div class="wrap-content featured-layout">
            <div class="featured-copy">
                <p class="section-eyebrow">Sản phẩm nổi bật</p>
                <h2>Những lựa chọn hợp với công trình cần độ bền và thẩm mỹ.</h2>
                <p>Bố cục giữ tinh thần template gốc nhưng giảm nhiễu, giúp người xem quét nhanh thông tin và đi tới chi tiết sản phẩm dễ hơn.</p>
            </div>
            <div class="featured-products">
                @foreach ($featuredProducts as $product)
                    @include('client.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-space">
        <div class="wrap-content">
            <div class="section-heading">
                <p class="section-eyebrow">Tin tức nổi bật</p>
                <h2>Kinh nghiệm chọn và dùng thiết bị</h2>
                <a href="{{ route('client.news') }}">Xem tin tức</a>
            </div>
            <div class="article-grid">
                @foreach ($articles as $article)
                    @include('client.partials.article-card', ['article' => $article])
                @endforeach
            </div>
        </div>
    </section>
@endsection
