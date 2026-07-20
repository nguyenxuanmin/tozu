@extends('client.layouts.master-page')

@section('title', 'Liên hệ')

@section('header')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endsection

@section('content')
    @include('client.partials.page-hero', [
        'title' => 'Liên hệ',
    ])

    <section class="section-space">
        <div class="wrap-content contact-layout">
            <form id="contactForm" class="contact-form" data-url-submit="{{route('client.process_contact')}}" data-url-complete="{{route('index')}}">
                <h2>Thông tin tư vấn</h2>
                <div class="form-grid">
                    <label>Họ và tên<input type="text" name="name" value=""></label>
                    <label>Số điện thoại<input type="text" name="phone" value=""></label>
                    <label>Email<input type="email" name="email" value=""></label>
                    <label>
                        Sản phẩm quan tâm
                        <select name="product">
                            @if (count($products))
                                @foreach ($products as $product)
                                    <option value="{{$product->id}}">{{$product->name}}</option>
                                @endforeach
                            @else
                                <option value="">Chọn sản phẩm</option>
                            @endif
                        </select>
                    </label>
                </div>
                <label>Nội dung<textarea rows="5" name="note"></textarea></label>
                <button type="submit">Gửi yêu cầu</button>
            </form>

            <aside class="contact-panel">
                <h2>Thông tin liên hệ</h2>
                <p><i class="bi bi-geo-alt"></i>{{$company->address }}</p>
                <p><i class="bi bi-telephone"></i>{{ $company->hotline }}</p>
                <p><i class="bi bi-envelope"></i>{{ $company->email }}</p>
            </aside>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        let urlSubmit = $('#contactForm').data('url-submit');
        let urlComplete = $('#contactForm').data('url-complete');
        $('#contactForm').on('submit', function(e){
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
