@php
    $brandName = $company->name ?? 'SHIGERUMIENNAM';
@endphp

<footer class="site-footer">
    <div class="footer-article">
        <div class="wrap-content footer-grid">
            <section>
                <h2>{{ $brandName }}</h2>
                <p>Đơn vị phân phối thiết bị bếp và phòng tắm theo phong cách Nhật, ưu tiên độ bền, tính ứng dụng và dịch vụ tư vấn rõ ràng.</p>
                <ul class="footer-contact">
                    <li><i class="bi bi-geo-alt"></i><span>{{ $company->address ?? 'TP. Hồ Chí Minh' }}</span></li>
                    <li><i class="bi bi-telephone"></i><span>{{ $company->hotline ?? '0869 668 579' }}</span></li>
                    <li><i class="bi bi-envelope"></i><span>{{ $company->email ?? 'ganbarukitchen@gmail.com' }}</span></li>
                </ul>
            </section>

            <section>
                <h2>Chính sách</h2>
                <ul class="footer-links">
                    <li><a href="{{ route('client.checkout') }}">Chính sách đặt hàng</a></li>
                    <li><a href="{{ route('client.checkout') }}">Chính sách thanh toán</a></li>
                    <li><a href="{{ route('client.contact') }}">Chính sách giao hàng</a></li>
                    <li><a href="{{ route('client.contact') }}">Chính sách bảo hành</a></li>
                </ul>
            </section>

            <section>
                <h2>Danh mục nổi bật</h2>
                <ul class="footer-links">
                    <li><a href="{{ route('client.products', ['category' => 'chau-rua-bat-shigeru']) }}">Chậu rửa bát Shigeru</a></li>
                    <li><a href="{{ route('client.products', ['category' => 'voi-rua-bat-kvk']) }}">Vòi rửa bát KVK</a></li>
                    <li><a href="{{ route('client.products', ['category' => 'phu-kien-tu-bep']) }}">Phụ kiện tủ bếp</a></li>
                    <li><a href="{{ route('client.news') }}">Tin tức tư vấn</a></li>
                </ul>
            </section>

            <section>
                <h2>Đăng ký tư vấn</h2>
                <form class="footer-form" data-consult-form>
                    <input type="tel" name="phone" placeholder="Số điện thoại của bạn" required>
                    <button type="submit">Gửi</button>
                </form>
                <p class="footer-note">Chúng tôi sẽ liên hệ lại để tư vấn sản phẩm phù hợp.</p>
            </section>
        </div>
    </div>

    <div class="footer-powered">
        <div class="wrap-content">
            <p>© {{ date('Y') }} <strong>{{ $brandName }}</strong>. All rights reserved.</p>
            <a class="floating-cart" href="{{ route('client.cart') }}" aria-label="Giỏ hàng">
                <i class="bi bi-cart3"></i><span data-cart-count>0</span>
            </a>
        </div>
    </div>
</footer>
