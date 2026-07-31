<footer class="site-footer">
    <div class="footer-article">
        <div class="wrap-content footer-grid">
            <section>
                <h2>Giới thiệu</h2>
                <ul class="footer-links">
                    <li><a href="{{ route('client.about') }}">Giới thiệu</a></li>
                    <li><a href="{{ route('client.products') }}">Sản phẩm</a></li>
                    <li><a href="{{ route('client.projects') }}">Dự án</a></li>
                    <li><a href="{{ route('client.news') }}">Tin tức</a></li>
                    <li><a href="{{ route('client.contact') }}">Liên hệ</a></li>
                    <li><a href="tel:{{$company->hotline}}">Hotline: {{$company->hotline}}</a></li>
                </ul>
            </section>

            <section>
                <h2>Phòng tắm</h2>
                @if (count($categories))
                    <ul class="footer-links">
                        @foreach ($categories->where('type', 'bathroom') as $category)
                            <li><a href="{{ route('client.products', ['type' => 'bathroom','category' => $category->slug]) }}">{{$category->name}}</a></li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section>
                <h2>Phòng bếp</h2>
                @if (count($categories))
                    <ul class="footer-links">
                        @foreach ($categories->where('type', 'kitchen') as $category)
                            <li><a href="{{ route('client.products', ['type' => 'kitchen','category' => $category->slug]) }}">{{$category->name}}</a></li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section>
                <h2>Đăng ký nhận tin</h2>
                <form id="subscriberForm" class="subscriber-form" data-url-submit="{{route('client.process_subscriber')}}" data-url-complete="{{route('index')}}">
                    <input type="email" name="email" value="" placeholder="Nhập email để nhận thông tin">
                    <button type="submit">Đăng ký</button>
                </form>
            </section>
        </div>
    </div>

    <div class="footer-powered">
        <div class="wrap-content">
            <p>© {{ date('Y') }} <strong>TOZU</strong>. All rights reserved.</p>
        </div>
    </div>
    <a class="floating-cart" href="{{ route('client.cart') }}" aria-label="Giỏ hàng">
        <i class="bi bi-cart3"></i><span data-cart-count>0</span>
    </a>
    <a class="floating-tiktok" href="https://www.tiktok.com/@omori_thietbibep" target="_blank" title="Tiktok">
        <i class="bi bi-tiktok"></i>
    </a>
    <a class="floating-facebook" href="https://www.facebook.com/profile.php?id=100082810973141" target="_blank" title="Facebook">
        <i class="bi bi-facebook"></i>
    </a>
    <a class="floating-youtube" href="https://www.youtube.com/@omoritv2319" target="_blank" title="youtube">
        <i class="bi bi-youtube"></i>
    </a>
    <a class="floating-hotline" href="tel:{{$company->hotline}}" target="_blank" title="hotline: {{$company->hotline}}">
        <i class="bi bi-telephone"></i>
    </a>
</footer>
