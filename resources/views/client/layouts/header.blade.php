@php
    $brandName = $company->name ?? 'SHIGERUMIENNAM';
    $logoPath = !empty($company?->logo)
        ? asset('storage/company/logo/' . $company->logo)
        : asset('template/thumbs/168x36x1/upload/photo/logo-shigeru-1251.png');
    $cartCount = 0;
    $navItems = [
        ['label' => 'Trang chủ', 'route' => 'index'],
        ['label' => 'Giới thiệu', 'route' => 'client.about'],
        ['label' => 'Sản phẩm', 'route' => 'client.products', 'children' => [
            ['label' => 'Chậu rửa bát Shigeru', 'url' => route('client.products', ['category' => 'chau-rua-bat-shigeru'])],
            ['label' => 'Vòi rửa bát KVK', 'url' => route('client.products', ['category' => 'voi-rua-bat-kvk'])],
            ['label' => 'Vòi lavabo', 'url' => route('client.products', ['category' => 'voi-lavabo'])],
            ['label' => 'Phụ kiện tủ bếp', 'url' => route('client.products', ['category' => 'phu-kien-tu-bep'])],
        ]],
        ['label' => 'Tin tức', 'route' => 'client.news'],
        ['label' => 'Liên hệ', 'route' => 'client.contact'],
    ];
@endphp

<header class="site-header" data-site-header>
    <div class="header-main">
        <div class="wrap-content header-main__inner">
            <form class="header-search" action="{{ route('client.products') }}" method="get">
                <input type="search" name="keyword" placeholder="Tìm sản phẩm..." aria-label="Tìm sản phẩm">
                <button type="submit" aria-label="Tìm kiếm"><i class="bi bi-search"></i></button>
            </form>

            <a class="header-logo" href="{{ route('index') }}" aria-label="{{ $brandName }}">
                <img src="{{ $logoPath }}" alt="{{ $brandName }}">
            </a>

            <div class="header-actions">
                <a class="consult-link" href="{{ route('client.contact') }}">Nhận tư vấn</a>
                <a class="cart-summary" href="{{ route('client.cart') }}" aria-label="Giỏ hàng">
                    <img src="{{ asset('template/assets/images/gh.png') }}" alt="">
                    <span>Giỏ hàng của bạn <strong>{{ $cartCount }}</strong> sản phẩm</span>
                </a>
            </div>

            <button class="mobile-menu-button" type="button" data-menu-open aria-label="Mở menu">
                <i class="bi bi-list"></i>
            </button>
        </div>
    </div>

    <nav class="desktop-nav" aria-label="Điều hướng chính">
        <ul class="wrap-content nav-list">
            @foreach ($navItems as $item)
                @php $isActive = request()->routeIs($item['route']) || (isset($item['children']) && request()->routeIs('client.product_detail')); @endphp
                <li>
                    <a class="{{ $isActive ? 'active' : '' }}" href="{{ route($item['route']) }}">{{ $item['label'] }}</a>
                    @if (!empty($item['children']))
                        <ul class="nav-dropdown">
                            @foreach ($item['children'] as $child)
                                <li><a href="{{ $child['url'] }}">{{ $child['label'] }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="mobile-drawer" data-menu-drawer>
        <div class="mobile-drawer__panel">
            <button class="mobile-drawer__close" type="button" data-menu-close aria-label="Đóng menu">
                <i class="bi bi-x-lg"></i>
            </button>
            <a class="mobile-drawer__logo" href="{{ route('index') }}">
                <img src="{{ $logoPath }}" alt="{{ $brandName }}">
            </a>
            <form class="mobile-search" action="{{ route('client.products') }}" method="get">
                <input type="search" name="keyword" placeholder="Tìm sản phẩm...">
                <button type="submit"><i class="bi bi-search"></i></button>
            </form>
            <ul class="mobile-nav">
                @foreach ($navItems as $item)
                    <li><a href="{{ route($item['route']) }}">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</header>
