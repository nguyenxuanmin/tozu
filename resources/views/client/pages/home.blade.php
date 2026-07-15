@extends('client.layouts.master-page')

@section('title', 'Trang chủ')

@section('content')
    @if (count($sliders))
        <section class="hero-slider" data-slider>
            @foreach ($sliders as $index => $slider)
                <article class="hero-slide {{ $index === 0 ? 'is-active' : '' }}">
                    <img src="{{asset('storage/sliders/'.$slider->image)}}" alt="{{ $slider['title'] }}">
                    @php
                        /*
                    @endphp
                    <div class="hero-slide__content">
                        <p>Thiết bị bếp - phòng tắm cao cấp</p>
                        <h1>{{ $slider['title'] }}</h1>
                        <span>{{ $slider['subtitle'] }}</span>
                        <a href="{{ route('client.products') }}">Xem sản phẩm</a>
                    </div>
                    @php
                        */
                    @endphp
                </article>
            @endforeach
            <div class="hero-slider__controls">
                <button type="button" data-slider-prev aria-label="Slide trước"><i class="bi bi-arrow-left"></i></button>
                <button type="button" data-slider-next aria-label="Slide sau"><i class="bi bi-arrow-right"></i></button>
            </div>
        </section>
    @endif
    
    @if ($about)
        <section class="home-intro section-space">
            <div class="wrap-content intro-grid">
                <div>
                    <p class="section-eyebrow">Giới thiệu</p>
                    <h2>{{$about->title}}</h2>
                </div>
                <div>
                    <p>{{$about->description}}</p>
                    <a class="text-link" href="{{ route('client.about') }}">Tìm hiểu thêm <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </section>
    @endif
    
    @if (count($categories))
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
    @endif
    
    @if (count($products))
        <section class="section-space">
            <div class="wrap-content">
                <div class="section-heading">
                    <h2>Sản phẩm mới</h2>
                    <a href="{{ route('client.products') }}">Xem tất cả</a>
                </div>
                <div class="product-grid">
                    @foreach ($products as $product)
                        @include('client.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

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

    @if (count($articles))
        <section class="section-space">
            <div class="wrap-content">
                <div class="section-heading">
                    <h2>Tin tức nổi bật</h2>
                    <a href="{{ route('client.news') }}">Xem tin tức</a>
                </div>
                <div class="article-grid">
                    @foreach ($articles as $article)
                        @include('client.partials.article-card', ['article' => $article])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
   
@endsection
