@extends('client.layouts.master-page')

@section('title', 'Liên hệ')

@section('content')
    @include('client.partials.page-hero', [
        'title' => 'Liên hệ',
        'description' => 'Gửi thông tin để được tư vấn sản phẩm và báo giá nhanh.',
    ])

    <section class="section-space">
        <div class="wrap-content checkout-layout">
            <form class="checkout-form" data-consult-form>
                <h2>Thông tin tư vấn</h2>
                <div class="form-grid">
                    <label>Họ và tên<input type="text" required></label>
                    <label>Số điện thoại<input type="tel" required></label>
                    <label>Email<input type="email"></label>
                    <label>Sản phẩm quan tâm<input type="text"></label>
                </div>
                <label>Nội dung<textarea rows="5"></textarea></label>
                <button type="submit">Gửi yêu cầu</button>
            </form>

            <aside class="contact-panel">
                <h2>Thông tin liên hệ</h2>
                <p><i class="bi bi-geo-alt"></i>{{ $company->address ?? 'TP. Hồ Chí Minh' }}</p>
                <p><i class="bi bi-telephone"></i>{{ $company->hotline ?? '0869 668 579' }}</p>
                <p><i class="bi bi-envelope"></i>{{ $company->email ?? 'ganbarukitchen@gmail.com' }}</p>
                <div class="map-placeholder">Bản đồ sẽ hiển thị tại đây khi cấu hình iframe trong admin.</div>
            </aside>
        </div>
    </section>
@endsection
