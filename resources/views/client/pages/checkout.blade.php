@extends('client.layouts.master-page')

@section('title', 'Đặt hàng')

@section('content')
    @include('client.partials.page-hero', [
        'title' => 'Đặt hàng không cần đăng nhập',
        'description' => 'Form đặt hàng, xác nhận đơn hàng và email thông báo theo phần trắng trong ảnh.',
    ])

    <section class="section-space">
        <div class="wrap-content checkout-layout">
            <form class="checkout-form" action="{{ route('client.order_success') }}" method="get">
                <h2>Thông tin nhận hàng</h2>
                <div class="form-grid">
                    <label>Họ và tên<input type="text" name="name" required></label>
                    <label>Số điện thoại<input type="tel" name="phone" required></label>
                    <label>Email<input type="email" name="email"></label>
                    <label>Tỉnh/Thành phố<input type="text" name="city" required></label>
                </div>
                <label>Địa chỉ<textarea name="address" rows="4" required></textarea></label>
                <label>Ghi chú<textarea name="note" rows="4"></textarea></label>

                <h2>Thanh toán</h2>
                <div class="payment-option">
                    <input type="radio" name="payment" id="payment-cod" checked>
                    <label for="payment-cod">COD - Thanh toán khi nhận hàng</label>
                </div>

                <button type="submit">Xác nhận đơn hàng</button>
            </form>

            <aside class="order-summary">
                <h2>Đơn hàng của bạn</h2>
                @foreach ($cartItems as $item)
                    <div><span>{{ $item['name'] }}</span><strong>{{ $item['price'] > 0 ? number_format($item['price'], 0, ',', '.') . 'đ' : 'Liên hệ' }}</strong></div>
                @endforeach
                <div class="order-summary__total"><span>Tổng cộng</span><strong>{{ number_format(collect($cartItems)->sum('price'), 0, ',', '.') }}đ</strong></div>
            </aside>
        </div>
    </section>
@endsection
