@extends('client.layouts.master-page')

@section('title', 'Sản phẩm')

@section('content')
    @include('client.partials.page-hero', [
        'title' => 'Sản phẩm',
        'description' => 'Danh sách sản phẩm với phân trang mô phỏng, sắp xếp và lọc cơ bản.',
    ])

    <section class="section-space">
        <div class="wrap-content catalog-layout">
            <aside class="catalog-sidebar">
                <h2>Danh mục</h2>
                <a class="{{ $activeCategory === '' ? 'active' : '' }}" href="{{ route('client.products') }}">Tất cả sản phẩm</a>
                @foreach ($categories as $category)
                    <a class="{{ $activeCategory === $category['slug'] ? 'active' : '' }}" href="{{ route('client.products', ['category' => $category['slug']]) }}">{{ $category['name'] }}</a>
                @endforeach
            </aside>

            <div class="catalog-main">
                <form class="catalog-toolbar" action="{{ route('client.products') }}" method="get">
                    <input type="search" name="keyword" value="{{ $keyword }}" placeholder="Tìm theo tên hoặc mã sản phẩm">
                    <select name="sort" aria-label="Sắp xếp">
                        <option value="">Sắp xếp mặc định</option>
                        <option value="new">Mới nhất</option>
                        <option value="price">Giá tăng dần</option>
                    </select>
                    <button type="submit">Lọc</button>
                </form>

                <div class="product-grid">
                    @forelse ($products as $product)
                        @include('client.partials.product-card', ['product' => $product])
                    @empty
                        <p class="empty-state">Không tìm thấy sản phẩm phù hợp.</p>
                    @endforelse
                </div>

                <nav class="pagination-clean" aria-label="Phân trang">
                    <a class="active" href="#">1</a>
                    <a href="#">2</a>
                    <a href="#">3</a>
                    <a href="#">Tiếp</a>
                </nav>
            </div>
        </div>
    </section>
@endsection
