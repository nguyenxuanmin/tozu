@extends('client.layouts.master-page')

@section('title', 'Giỏ hàng')

@section('content')
    @include('client.partials.page-hero', [
        'title' => 'Giỏ hàng',
    ])

    <section class="section-space">
        <div class="wrap-content cart-layout">
            <div class="cart-table" data-cart-table>
                <p class="empty-state" data-cart-empty>Giỏ hàng đang trống.</p>
            </div>

            <aside class="order-summary">
                <h2>Tổng đơn hàng</h2>
                <div><span>Tạm tính</span><strong data-cart-subtotal>0đ</strong></div>
                <div class="order-summary__total"><span>Tổng cộng</span><strong data-cart-total>0đ</strong></div>
                <a href="{{ route('client.checkout') }}">Tiến hành đặt hàng</a>
            </aside>
        </div>
    </section>
@endsection
