<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{route('admin')}}" class="brand-link">
            @if (!empty($company->logo))

                <img src="{{ asset(config('app.upload_url') . '/company/logo/' . basename($company->logo)) }}" alt="{{$company->name}}" class="brand-image opacity-75 shadow" />
            @else
                <img src="{{asset('library/admin/AdminLTEFullLogo.png')}}" alt="AdminLTE Logo" class="brand-image opacity-75 shadow" />
            @endif
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{route('list_slider')}}" class="nav-link @if (request()->is('slider*')) active @endif">
                        <p>Slider</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('show_about')}}" class="nav-link @if (request()->is('about*')) active @endif">
                        <p>Giới thiệu</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('list_category')}}" class="nav-link @if (request()->is('category*')) active @endif">
                        <p>Danh mục sản phẩm</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('list_product')}}" class="nav-link @if (request()->is('product*')) active @endif">
                        <p>Sản phẩm</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('list_order')}}" class="nav-link @if (request()->is('order*')) active @endif">
                        <p>Đơn hàng</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('list_project')}}" class="nav-link @if (request()->is('project*')) active @endif">
                        <p>Dự án</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('list_article')}}" class="nav-link @if (request()->is('article*')) active @endif">
                        <p>Tin tức</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('list_contact')}}" class="nav-link @if (request()->is('contact*')) active @endif">
                        <p>Liên hệ</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('list_subscriber')}}" class="nav-link @if (request()->is('subscriber*')) active @endif">
                        <p>Đăng ký nhận tin</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('company')}}" class="nav-link @if (request()->is('company')) active @endif">
                        <p>Thông tin công ty</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>