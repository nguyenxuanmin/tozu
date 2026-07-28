@php 
    $cartCount = 0;
    $kitchenChildren = [];
    $bathroomChildren = [];
    foreach ($categories->where('type', 'kitchen') as $category) {
        $kitchenChildren[] = [
            'label' => $category->name,
            'url' => route('client.products', [
                'type' => 'kitchen',
                'category' => $category->slug,
            ]),
        ];
    }
    foreach ($categories->where('type', 'bathroom') as $category) {
        $bathroomChildren[] = [
            'label' => $category->name,
            'url' => route('client.products', [
                'type' => 'bathroom',
                'category' => $category->slug,
            ]),
        ];
    }
    $navItems = [
        ['label' => 'Trang chủ', 'route' => 'index'],
        ['label' => 'Giới thiệu', 'route' => 'client.about'],
        ['label' => 'Thiết bị phòng tắm', 'route' => 'client.products', 'params' => ['type' => 'bathroom'], 'children' => $bathroomChildren],
        ['label' => 'Thiết bị nhà bếp', 'route' => 'client.products', 'params' => ['type' => 'kitchen'], 'children' => $kitchenChildren],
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
                    $currentType = request()->query('type');

                    if (request()->routeIs('client.product_detail')) {
                        $currentType = optional($product->category)->type;
                    }

                    $isActive =
                        (
                            $item['route'] === 'client.products' &&
                            (
                                ($currentType === 'bathroom' && ($item['params']['type'] ?? null) === 'bathroom') ||
                                ($currentType === 'kitchen' && ($item['params']['type'] ?? null) === 'kitchen') ||
                                ($currentType === null && !isset($item['params']['type']))
                            )
                        )
                        || ($item['route'] === 'client.projects' && (request()->routeIs('client.projects') || request()->routeIs('client.project_detail')))
                        || ($item['route'] === 'client.news' && (request()->routeIs('client.news') || request()->routeIs('client.article_detail')));
                @endphp
                <li>
                    <a class="{{ $isActive ? 'active' : '' }}" href="{{ route($item['route'], $item['params'] ?? []) }}">{{ $item['label'] }}</a>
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
                            <a href="{{ route($item['route'], $item['params'] ?? []) }}">{{ $item['label'] }}</a>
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
