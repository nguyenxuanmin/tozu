@extends('client.layouts.master-page')

@section('title', 'Giới thiệu')

@section('content')
    @include('client.partials.page-hero', [
        'title' => 'Giới thiệu',
        'description' => 'Định hướng xây dựng website thiết bị bếp và phòng tắm cao cấp, giữ 70% tinh thần template mẫu.',
    ])

    <section class="section-space">
        <div class="wrap-content split-content">
            <div>
                <p class="section-eyebrow">Về chúng tôi</p>
                <h2>Chọn lọc sản phẩm kỹ, tư vấn rõ và đặt trải nghiệm sử dụng lâu dài lên trước.</h2>
            </div>
            <div class="rich-text">
                <p>Website được dựng theo nhóm nội dung trong phần trắng của ảnh: trang chủ, danh sách sản phẩm, chi tiết sản phẩm, giỏ hàng, đặt hàng, thanh toán và tin tức. Phần hình ảnh, nhịp bố cục, sắc đỏ thương hiệu và card sản phẩm được giữ gần template gốc.</p>
                <p>Phần được làm mới tập trung vào sự sạch sẽ của HTML/CSS/JS, responsive tốt hơn, class có nghĩa và các khối nội dung dễ mở rộng khi đưa dữ liệu thật từ admin Laravel vào.</p>
            </div>
        </div>
    </section>
@endsection
