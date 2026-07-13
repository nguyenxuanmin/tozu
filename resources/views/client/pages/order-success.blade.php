@extends('client.layouts.master-page')

@section('title', 'Đặt hàng thành công')

@section('content')
    @include('client.partials.page-hero', [
        'title' => 'Đặt hàng thành công',
        'description' => 'Đơn hàng đã được ghi nhận. Email thông báo sẽ được tích hợp ở bước backend tiếp theo.',
    ])

    <section class="section-space">
        <div class="wrap-content success-box">
            <i class="bi bi-check2-circle"></i>
            <h2>Cảm ơn bạn đã đặt hàng</h2>
            <p>Đội ngũ tư vấn sẽ kiểm tra thông tin và liên hệ xác nhận trong thời gian sớm nhất.</p>
            <a href="{{ route('client.products') }}">Tiếp tục xem sản phẩm</a>
        </div>
    </section>
@endsection
