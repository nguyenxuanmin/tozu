@extends('client.layouts.master-page')

@section('title', $title)

@section('content')
    @include('client.partials.page-hero', [
        'title' => $title,
    ])

    <section class="section-space">
        <div class="wrap-content">
            <div class="catalog-main">
                <form class="catalog-toolbar" action="{{ url()->current() }}" method="get">
                    <input type="search" name="keyword" value="{{ $keyword }}" placeholder="Tìm theo tên hoặc mã sản phẩm">
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                    <input type="hidden" name="type" value="{{ $type }}">
                    <select name="sort">
                        <option value="" {{ $sort === '' ? 'selected' : '' }}>Sắp xếp mặc định</option>
                        <option value="new" {{ $sort === 'new' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="price-up" {{ $sort === 'price-up' ? 'selected' : '' }}>Giá tăng dần</option>
                        <option value="price-down" {{ $sort === 'price-down' ? 'selected' : '' }}>Giá giảm dần</option>
                    </select>
                    <button type="submit">Lọc</button>
                </form>
                
                @if (count($products))
                    <div class="product-grid">
                        @foreach ($products as $product)
                            @include('client.partials.product-card', ['product' => $product])
                        @endforeach
                    </div>
                @else
                    <p class="empty-state">Không tìm thấy sản phẩm phù hợp.</p>
                @endif
                

                @if ($products->hasPages())
                    <div class="catalog-pagination">
                        {{ $products->appends(request()->query())->links('client.layouts.pagination') }}
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
