<footer class="site-footer">
    <div class="footer-article">
        <div class="wrap-content footer-grid">
            <section>
                <h2>{{ $company->name }}</h2>
                <ul class="footer-contact">
                    <li><i class="bi bi-geo-alt"></i><span>{{ $company->address }}</span></li>
                    <li><i class="bi bi-telephone"></i><span>{{ $company->hotline }}</span></li>
                    <li><i class="bi bi-envelope"></i><span>{{ $company->email }}</span></li>
                </ul>
            </section>

            <section>
                <h2>Chính sách</h2>
                @if (count($policies))
                    <ul class="footer-links">
                        @foreach ($policies as $policy)
                            <li><a href="{{ route('client.policy_detail', $policy->slug) }}">{{$policy->title}}</a></li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section>
                <h2>Danh mục sản phẩm</h2>
                @if (count($categories))
                    <ul class="footer-links">
                        @foreach ($categories as $category)
                            <li><a href="{{ route('client.products', ['category' => $category->slug]) }}">{{$category->name}}</a></li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>

    <div class="footer-powered">
        <div class="wrap-content">
            <p>© {{ date('Y') }} <strong>{{ $company->name }}</strong>. All rights reserved.</p>
            <a class="floating-cart" href="{{ route('client.cart') }}" aria-label="Giỏ hàng">
                <i class="bi bi-cart3"></i><span data-cart-count>0</span>
            </a>
        </div>
    </div>
</footer>
