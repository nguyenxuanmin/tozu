<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @if (!empty($company->favicon))
            <link rel="icon" href="{{ asset(config('app.upload_url') . '/company/favion/' . basename($company->favion)) }}" type="favicon">
        @endif
        <title>@yield('title')</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous"/>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI=" crossorigin="anonymous"/>
        <link rel="stylesheet" href="{{asset('css/admin.css')}}"/>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.1/dist/summernote-bs5.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css" integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0=" crossorigin="anonymous"/>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.1/dist/summernote-bs5.min.js"></script>
        @yield('style')
    </head>
    <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
        <div class="app-wrapper">
            @include('admin.layouts.sidebar')
            @include('admin.layouts.menu')
            <main class="app-main">
                @yield('content')
            </main>
            @include('admin.layouts.footer')
        </div>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
        <script src="{{asset('js/admin.js')}}"></script>
        @yield('scripts')
        <script>
            const csrfToken = $('meta[name="csrf-token"]').attr('content');
            $(document).ready(function() {
                toastr.options = {
                    "positionClass": "toast-bottom-right"
                }
                
                if ($('#contentSummernote').length) {
                    $('#contentSummernote').summernote({
                        height: 300,
                        toolbar: [
                            ['style', ['style']],
                            ['font', ['bold', 'underline', 'clear']],
                            ['fontname', ['fontname']],
                            ['fontsize', ['fontsize']],
                            ['color', ['color']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['table', ['table']],
                            ['insert', ['link', 'picture', 'video']],
                            ['view', ['fullscreen', 'codeview', 'help']]
                        ],
                        callbacks:{
                            onImageUpload: function(files) {
                                for (const file of files) {
                                    uploadSummernote(file, this);
                                }
                            }
                        },
                    });

                    function uploadSummernote(file, editor){
                        let formData = new FormData();
                        formData.append('file', file);
                        $.ajax({
                            url: "{{route('upload_image')}}",
                            headers: {
                                'X-CSRF-TOKEN': csrfToken
                            },
                            type: 'POST',
                            data: formData,
                            contentType: false,
                            processData: false, 
                            success: function(response) {
                                if (response.success == true) {
                                    $(editor).summernote('insertImage', response.url);
                                }else{
                                    Swal.fire({
                                        text: response.message,
                                        icon: "error",
                                        showConfirmButton: false,
                                        timer: 2000
                                    });
                                }
                            },
                            error: function(xhr) {
                                console.log(xhr);
                            }
                        });
                    }
                }

                if ($('.currency-input').length) {
                    $('.currency-input').on('input', function () {
                        let value = $(this).val().replace(/[^0-9]/g, '');
                        let formatted = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        $(this).val(formatted);
                    });
                }

                if ($('#imageUpload').length) {
                    document.getElementById('imageUpload').addEventListener('change', function(event) {
                        const file = event.target.files[0];
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const imageUrl = e.target.result;
                                const imgElement = document.getElementById('imageContent'); 
                                imgElement.src = imageUrl; 
                                imgElement.style.display = 'block';
                            }
                            reader.readAsDataURL(file);
                        }
                    });
                }

                if ($('#imageMobileUpload').length) {
                    document.getElementById('imageMobileUpload').addEventListener('change', function(event) {
                        const file = event.target.files[0];
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const imageUrl = e.target.result;
                                const imgElement = document.getElementById('imageMobileContent'); 
                                imgElement.src = imageUrl; 
                                imgElement.style.display = 'block';
                            }
                            reader.readAsDataURL(file);
                        }
                    });
                }

                if ($('#submitForm').length) {
                    let urlSubmit = $('#submitForm').data('url-submit');
                    let urlComplete = $('#submitForm').data('url-complete');
                    $('#submitForm').on('submit', function(e){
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
                                            if(urlComplete != ""){
                                                location.href = urlComplete;
                                            }else{
                                                location.reload();
                                            }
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
                }
            });

            function deleteItem(id,transaction,url,action = null){
                Swal.fire({
                    text: 'Bạn có muốn xóa '+transaction+'?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Xóa',
                    cancelButtonText: 'Huỷ bỏ'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            headers: {
                                'X-CSRF-TOKEN': csrfToken
                            },
                            type: 'POST',
                            data: {id: id, action: action},
                            success: function(response) {
                                Swal.fire({
                                    text: "Xóa thành công!",
                                    icon: "success",
                                    showConfirmButton: false,
                                    timer: 1500
                                }).then((result) => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                console.log(xhr);
                            }
                        });
                    }
                });
            }

            function deletePhoto(id,url,action = null) {
                Swal.fire({
                    text: 'Bạn có muốn xóa hình ảnh này?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Xóa',
                    cancelButtonText: 'Huỷ bỏ'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            headers: {
                                'X-CSRF-TOKEN': csrfToken
                            },
                            type: 'POST',
                            data: {id: id, action: action},
                            success: function(response) {
                                Swal.fire({
                                    text: "Xóa thành công!",
                                    icon: "success",
                                    showConfirmButton: false,
                                    timer: 1500
                                }).then((result) => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                console.log(xhr);
                            }
                        });
                    }
                });
            }
        </script>
    </body>
</html>