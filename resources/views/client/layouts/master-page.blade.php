<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>

    <meta name="description" content="{{ $descSeo  }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $titleSeo  }}">
    <meta property="og:description" content="{{ $descSeo }}">
    <meta property="og:image" content="{{ $imageSeo }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Tozu">

    @if (!empty($company->favicon))
        <link rel="icon" href="{{ asset(config('app.upload_url') . '/company/favicon/' . basename($company->favicon)) }}">
    @endif
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" href="{{ asset('template/assets/bootstrap-icons/font/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/storefront.css') }}">
</head>
<body>
    <div class="site-shell">
        @include('client.layouts.header')
        <main>
            @yield('content')
        </main>
        @include('client.layouts.footer')
    </div>

    <button class="back-to-top" type="button" aria-label="Lên đầu trang">
        <i class="bi bi-arrow-up-short"></i>
    </button>
    <script src="{{ asset('js/storefront.js') }}"></script>
    <script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        $(document).ready(function() {
            if ($('.my-slider').length) {
                $('.my-slider').slick({
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    nextArrow:
                        '<div class="slick-arrow slick-next"><i class="bi bi-arrow-right"></i></div>',
                    prevArrow:
                        '<div class="slick-arrow slick-prev"><i class="bi bi-arrow-left"></i></div>',
                    autoplay: true,
                    arrows: true,
                    fade: true,
                    autoplaySpeed: 3000
                });
            }

            if ($('.my-product').length) {
                $(".my-product").slick({
                    slidesToShow: 4,
                    slidesToScroll: 1,
                    nextArrow:
                        '<div class="slick-arrow slick-next"><i class="bi bi-chevron-right" aria-hidden="true"></i></div>',
                    prevArrow:
                        '<div class="slick-arrow slick-prev"><i class="bi bi-chevron-left" aria-hidden="true"></i></div>',
                    autoplay: true,
                    arrows: true,
                    autoplaySpeed: 5000,
                    responsive: [
                        {
                        breakpoint: 1026,
                            settings: {
                                slidesToShow: 3
                            }
                        },
                        {
                        breakpoint: 992,
                            settings: {
                                slidesToShow: 2
                            }
                        }
                    ]
                });
            }
        });

        let urlSubscriberSubmit = $('#subscriberForm').data('url-submit');
        let urlSubscriberComplete = $('#subscriberForm').data('url-complete');
        $('#subscriberForm').on('submit', function(e){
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
                url: urlSubscriberSubmit,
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
                                location.href = urlSubscriberComplete;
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

    @yield('scripts')
</body>
</html>
