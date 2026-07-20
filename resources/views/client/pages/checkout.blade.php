@extends('client.layouts.master-page')

@section('title', 'Đặt hàng')

@section('header')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endsection

@section('content')
    @include('client.partials.page-hero', [
        'title' => 'Đặt hàng',
    ])

    <section class="section-space">
        <div class="wrap-content checkout-layout">
            <form id="checkoutForm" class="checkout-form" data-url-submit="{{route('client.process_order')}}" data-url-complete="{{route('client.order_success')}}">
                <input type="hidden" name="cart_items" value="" data-cart-items-input>
                <input type="hidden" name="total" value="" data-total-input>
                <h2>Thông tin nhận hàng</h2>
                <div class="form-grid">
                    <label>Họ và tên<input type="text" name="name"></label>
                    <label>Số điện thoại<input type="text" name="phone"></label>
                    <label>Email<input type="text" name="email"></label>
                    <label>Tỉnh/Thành phố<input type="text" name="city"></label>
                </div>
                <label>Địa chỉ<textarea name="address" rows="4"></textarea></label>
                <label>Ghi chú<textarea name="note" rows="4"></textarea></label>

                <button type="submit">Xác nhận đơn hàng</button>
            </form>

            <aside class="order-summary">
                <h2>Đơn hàng của bạn</h2>
                <div data-checkout-items></div>
                <div class="order-summary__total"><span>Tổng cộng</span><strong data-checkout-total>0đ</strong></div>
            </aside>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        let urlSubmit = $('#checkoutForm').data('url-submit');
        let urlComplete = $('#checkoutForm').data('url-complete');
        $('#checkoutForm').on('submit', function(e){
            e.preventDefault();
            var formData = new FormData(this);
            let timerInterval;
            Swal.fire({
                title: "Đang thực hiện",
                timer: 8000,
                timerProgressBar: true,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            $.ajax({
                url: urlSubmit,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false, 
                success: function(response) {
                    setTimeout(function() {
                        if (response.success == true) {
                            localStorage.removeItem('client_cart');
                            Swal.fire({
                                text: "Thành công!",
                                icon: "success",
                                showConfirmButton: false,
                                timer: 1500
                            }).then((result) => {
                                location.href = urlComplete;
                            });
                        }else{
                            Swal.fire({
                                text: response.message,
                                icon: "error",
                                showConfirmButton: false,
                                timer: 2000
                            });
                        }
                    }, 1500);
                },
                error: function(xhr) {
                    console.log(xhr);
                }
            });
        });
    </script>
@endsection