@extends('client.layouts.master-page')

@section('title', 'Trang chủ')

@section('content')
    @if (count($sliders))
        <section class="section-slider">
            <div class="my-slider">
                @foreach ($sliders as $slider)
                    <div class="item-slider">
                        <picture>
                            <source media="(max-width:768px)"
                                    srcset="@if(!empty($slider->image_mobile)){{ asset(config('app.upload_url') . '/sliders/' . basename($slider->image_mobile)) }}@else {{ asset(config('app.upload_url') . '/sliders/' . basename($slider->image)) }} @endif">
                            <img src="{{ asset(config('app.upload_url') . '/sliders/' . basename($slider->image)) }}"
                                alt="{{ $slider['title'] }}">
                        </picture>
                    </div>
                @endforeach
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
    
    <section class="category-strip">
        <div class="wrap-content category-grid">
            <a href="{{ route('client.products', ['type' => 'bathroom']) }}">
                <span>Thiết bị phòng tắm</span>
                <i class="bi bi-arrow-up-right"></i>
            </a>
             <a href="{{ route('client.products', ['type' => 'kitchen']) }}">
                <span>Thiết bị phòng bếp</span>
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </div>
    </section>

    @if (count($featuredproducts))
        <section class="section-space">
            <div class="wrap-content">
                <div class="section-heading">
                    <h2>Sản phẩm nổi bật</h2>
                    <a href="{{ route('client.products') }}">Xem tất cả</a>
                </div>
                <div class="my-product">
                    @foreach ($featuredproducts as $product)
                        <div class="product-slider">
                            @include('client.partials.product-card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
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
    
    @if (count($projects))
        <section class="featured-band section-space">
            <div class="wrap-content featured-layout">
                <div class="featured-copy">
                    <p class="section-eyebrow">Dự án tiêu biểu</p>
                    <h2>Những công trình được tạo nên từ sự bền vững, tinh tế và đúng nhu cầu sử dụng.</h2>
                    <p>Mỗi dự án mang đến giải pháp thiết kế hài hòa giữa thẩm mỹ, độ bền và trải nghiệm sử dụng lâu dài cho không gian sống và làm việc.</p>
                </div>
                <div class="featured-projects">
                    @foreach ($projects as $project)
                        @include('client.partials.project-card', ['project' => $project])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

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
