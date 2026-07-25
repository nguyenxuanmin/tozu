@php 
    $cartCount = 0;
    $children = [];
    foreach ($categories as $category) {
        $children[] = [
            'label' => $category->name,
            'url' => route('client.products', ['category' => $category->slug]),
        ];
    }
    $navItems = [
        ['label' => 'Trang chủ', 'route' => 'index'],
        ['label' => 'Giới thiệu', 'route' => 'client.about'],
        ['label' => 'Sản phẩm', 'route' => 'client.products', 'children' => $children],
        ['label' => 'Dự án', 'route' => 'client.projects'],
        ['label' => 'Tin tức', 'route' => 'client.news'],
        ['label' => 'Liên hệ', 'route' => 'client.contact'],
    ];
@endphp

<header class="site-header" data-site-header>
    <div class="header-main">
        <div class="wrap-content header-main__inner">
            <a class="header-logo" href="{{ route('index') }}" aria-label="{{$company->name}}">
                @if (!empty($company->logo))
                    <img src="{{ asset(config('app.upload_url') . '/company/logo/' . basename($company->logo)) }}" alt="{{$company->name}}">
                @else
                    <img src="{{asset('library/admin/AdminLTEFullLogo.png')}}" alt="AdminLTE Logo">
                @endif
            </a>

            <form class="header-search" action="{{ route('client.products') }}" method="get">
                <input type="search" name="keyword" placeholder="Tìm sản phẩm..." aria-label="Tìm sản phẩm">
                <button type="submit" aria-label="Tìm kiếm"><i class="bi bi-search"></i></button>
            </form>

            <div class="header-actions">
                <a class="consult-link" href="https://zalo.me/{{$company->hotline}}" target="_blank">Nhận tư vấn</a>
                <a class="cart-summary" href="{{ route('client.cart') }}" aria-label="Giỏ hàng">
                    <img src="{{asset('library/client/gh.png')}}" alt="Giỏ hàng">
                    <span>Giỏ hàng của bạn<br><strong data-cart-count>{{ $cartCount }}</strong> sản phẩm</span>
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
                @php
                    $isActive = request()->routeIs($item['route'])
                        || (isset($item['children']) && request()->routeIs('client.product_detail'))
                        || ($item['route'] === 'client.projects' && request()->routeIs('client.project_detail'))
                        || ($item['route'] === 'client.news' && request()->routeIs('client.article_detail'));
                @endphp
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
                @if (!empty($company->logo))
                    <img src="{{ asset(config('app.upload_url') . '/company/logo/' . basename($company->logo)) }}" alt="{{$company->name}}">
                @else
                    <img src="{{asset('library/admin/AdminLTEFullLogo.png')}}" alt="AdminLTE Logo">
                @endif
            </a>
            <form class="mobile-search" action="{{ route('client.products') }}" method="get">
                <input type="search" name="keyword" placeholder="Tìm sản phẩm...">
                <button type="submit"><i class="bi bi-search"></i></button>
            </form>
            <ul class="mobile-nav">
                @foreach ($navItems as $item)
                    <li class="mobile-nav__item">
                        <div class="mobile-nav__link-row">
                            <a href="{{ route($item['route']) }}">{{ $item['label'] }}</a>
                            @if (!empty($item['children']))
                                <button type="button" class="mobile-nav__toggle" data-mobile-submenu-toggle aria-expanded="false" aria-label="Mở {{ $item['label'] }}">
                                    <i class="bi bi-chevron-down"></i>
                                </button>
                            @endif
                        </div>
                        @if (!empty($item['children']))
                            <ul class="mobile-nav__children">
                                @foreach ($item['children'] as $child)
                                    <li><a href="{{ $child['url'] }}">{{ $child['label'] }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</header>
