@extends('client.layouts.master-page')

@section('title', 'Giỏ hàng')

@section('content')
    @include('client.partials.page-hero', [
        'title' => 'Giỏ hàng',
        'description' => 'Thêm, xóa sản phẩm, cập nhật số lượng và xem tổng tiền.',
    ])

    <section class="section-space">
        <div class="wrap-content cart-layout">
            <div class="cart-table" data-cart-table>
                @foreach ($cartItems as $item)
                    <article class="cart-row" data-cart-row data-price="{{ $item['price'] ?: 0 }}">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                        <div>
                            <h2>{{ $item['name'] }}</h2>
                            <p>{{ $item['code'] }}</p>
                        </div>
                        <div class="quantity-control compact" data-quantity>
                            <button type="button" data-quantity-minus>-</button>
                            <input type="number" value="1" min="1" aria-label="Số lượng {{ $item['name'] }}">
                            <button type="button" data-quantity-plus>+</button>
                        </div>
                        <strong data-row-total>{{ number_format($item['price'], 0, ',', '.') }}đ</strong>
                        <button class="remove-row" type="button" data-remove-row aria-label="Xóa {{ $item['name'] }}"><i class="bi bi-trash"></i></button>
                    </article>
                @endforeach
            </div>

            <aside class="order-summary">
                <h2>Tổng đơn hàng</h2>
                <div><span>Tạm tính</span><strong data-cart-subtotal>0đ</strong></div>
                <div><span>Giao hàng</span><strong>Miễn phí nội thành</strong></div>
                <div class="order-summary__total"><span>Tổng cộng</span><strong data-cart-total>0đ</strong></div>
                <a href="{{ route('client.checkout') }}">Tiến hành đặt hàng</a>
            </aside>
        </div>
    </section>
@endsection
