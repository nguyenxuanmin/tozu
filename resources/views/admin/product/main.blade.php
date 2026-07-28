@extends('admin.layouts.master-page')

@section('title')
    {{$titlePage}}
@endsection

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">{{$titlePage}}</h3></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{route('admin')}}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{route('list_product')}}">Sản phẩm</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{$titlePage}}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="card card-primary card-outline mb-4">
                <form id="submitForm" enctype="multipart/form-data" data-url-submit="{{route('save_product')}}" data-url-complete="{{route('list_product')}}">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Mã sản phẩm</label>
                                    <input type="text" class="form-control" name="code" value="@if (isset($product)){{$product->code}}@endif" @if($action == 'edit') readonly @endif>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tên sản phẩm</label>
                                    <input type="text" class="form-control" name="name" value="@if (isset($product)){{$product->name}}@endif">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Hình ảnh sản phẩm <font style="color: red;">(500 x 500)</font></label>
                                    <input type="file" class="form-control mb-3" name="image" id="imageUpload" accept="image/*">
                                    <div class="imageContent">
                                        <img id="imageContent" src="@if (isset($product) && !empty($product->image)){{ asset(config('app.upload_url') . '/products/' . basename($product->image)) }}@else{{asset('library/admin/default-image.png')}}@endif" alt="Image preview" style="max-width: 100%; max-height: 200px;">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Hình ảnh đính kèm <font style="color: red;">(500 x 500)</font></label>
                                    <input type="file" name="productImage[]" id="imageUploads" class="form-control mb-3" multiple accept="image/*">
                                    <div id="previewImageUploads"></div>
                                </div>
                                <div class="mb-3">
                                    @if (isset($product) && $action != 'copy')
                                        <div class="d-flex flex-wrap justify-content-start align-items-start gap-2">
                                            @foreach ($product->productImages as $key => $item)
                                                <div class="list-image">
                                                    <img src="{{ asset(config('app.upload_url') . '/products/' . basename($item->image)) }}" alt="{{$product->name}}">
                                                    <i class="fa-solid fa-xmark" onclick="deletePhoto({{$item->id}},'{{route('delete_product_image')}}')"></i>
                                                    <input type="number" class="form-control stt" name="sttProductImage[]" value="@if($item->sort_order > 0){{$item->sort_order}}@else{{$key + 1}}@endif" min="1">
                                                    <input type="hidden" class="form-control" name="idProductImage[]" value="{{$item->id}}">
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Danh mục sản phẩm</label>
                                        <select class="form-select" name="category">
                                            @if (isset($categories))
                                                @if (!isset($product) || (isset($product) && empty($product->category_id)))
                                                    <option selected disabled value="">Chọn danh mục</option>
                                                @endif
                                                @foreach ($categories as $item)
                                                    <option @if (isset($product) && $item->id == $product->category_id) selected @endif value="{{$item->id}}">{{$item->name}}</option>
                                                @endforeach
                                            @else
                                                <option selected disabled value="">Chọn danh mục</option>
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label class="form-label">Giá</label>
                                        <input type="text" class="form-control currency-input" name="price" value="@if (isset($product) && $product->price > 0){{number_format($product->price, 0, ',', '.')}}@endif" placeholder="0">
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label class="form-label">Giá giảm</label>
                                        <input type="text" class="form-control currency-input" name="discount" value="@if (isset($product) && $product->discount > 0){{number_format($product->discount, 0, ',', '.')}}@endif" placeholder="0">
                                    </div>
                                    <div class="col-12">
                                        <div class="card card-success card-outline">
                                            <div class="card-header">
                                                <div class="text-end"><a href="javascript:void(0);" onclick="addColumn();" class="btn btn-success">Thêm thông số</a></div>
                                            </div>
                                            <div class="card-body">
                                                <div id="productDetailRows">
                                                    <div class="row mb-2 product-detail-row">
                                                        <div class="col-2">
                                                            <label class="form-label">Số thứ tự</label>
                                                        </div>
                                                        <div class="col-4">
                                                            <label class="form-label">Thông số</label>
                                                        </div>
                                                        <div class="col-5">
                                                            <label class="form-label">Chi tiết</label>
                                                        </div>
                                                        <div class="col-1"></div>
                                                    </div>
                                                    @if (!isset($product) || (isset($product) && count($product->productDetails) <= 0) || $action == 'copy')
                                                        <div class="row mb-2 product-detail-row">
                                                            <div class="col-2">
                                                                <input type="number" class="form-control stt" name="sttProductDetail[]" value="1" min='1'>
                                                            </div>
                                                            <div class="col-4">
                                                                <input type="text" class="form-control" name="titleProductDetail[]" value="">
                                                            </div>
                                                            <div class="col-5">
                                                                <input type="text" class="form-control" name="descProductDetail[]" value="">
                                                            </div>
                                                            <div class="col-1">
                                                                <input type="hidden" name="idProductDetail[]" value="">
                                                            </div>
                                                        </div>
                                                    @else
                                                        @foreach ($product->productDetails as $key => $item)
                                                            <div class="row mb-2 product-detail-row">
                                                                <div class="col-2">
                                                                    <input type="number" class="form-control stt" name="sttProductDetail[]" value="@if($item->sort_order > 0){{$item->sort_order}}@else{{$key + 1}}@endif" min='1'>
                                                                </div>
                                                                <div class="col-4">
                                                                    <input type="text" class="form-control" name="titleProductDetail[]" value="{{$item->title}}">
                                                                </div>
                                                                <div class="col-5">
                                                                    <input type="text" class="form-control" name="descProductDetail[]" value="{{$item->description}}">
                                                                </div>
                                                                <div class="col-1">
                                                                    <a href="javascript:void(0);" class="btn btn-outline-danger" title="Xóa" onclick="deleteItem({{$item->id}},'thông số kỹ thuật','{{route('delete_product_detail')}}');"><i class="fa-solid fa-trash"></i></a>
                                                                    <input type="hidden" name="idProductDetail[]" value="{{$item->id}}">
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @endif
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Thông tin sản phẩm</label>
                                <textarea name="content" id="contentSummernote">@if (isset($product)){{$product->content}}@endif</textarea>
                            </div>
                            <div class="col-12 mb-3 text-end">
                                @if ($action == 'add' || $action == 'copy')
                                    <button class="btn btn-primary">Thêm</button>
                                @else
                                    <button class="btn btn-info">Cập nhật</button>
                                @endif
                                <a href="{{route('list_product')}}" class="btn btn-dark">Trở lại</a>
                            </div>
                        </div>
                    </div>  
                    <input type="hidden" name="action" value="{{$action}}">
                    <input type="hidden" name="id" value="@if (isset($product)){{$product->id}}@endif">
                    <input type="hidden" name="countProductDetail" id="countProductDetail" value="@if(isset($product) && count($product->productDetails) > 0 && $action != 'copy'){{count($product->productDetails)}}@else{{1}}@endif">
                    <input type="hidden" name="countProductImage" id="countProductImage" value="@if(isset($product) && count($product->productImages) > 0 && $action != 'copy'){{count($product->productImages)}}@else{{0}}@endif">
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function addColumn() {
            let countProductDetail = parseInt(document.getElementById('countProductDetail').value);
            countProductDetail += 1;
            const container = document.getElementById('productDetailRows');
            const row = document.createElement('div');
            row.className = 'row mb-2 product-detail-row';
            row.innerHTML = `
                <div class="col-2">
                    <input type="number" class="form-control stt" name="sttProductDetail[]" value="${countProductDetail}" min='1'>
                </div>
                <div class="col-4">
                    <input type="text" class="form-control" name="titleProductDetail[]" value="">
                </div>
                <div class="col-5">
                    <input type="text" class="form-control" name="descProductDetail[]" value="">
                </div>
                <div class="col-1">
                    <input type="hidden" name="idProductDetail[]" value="">
                </div>
            `;

            container.appendChild(row);
            document.getElementById('countProductDetail').value = countProductDetail;
        }

        $(document).on('blur', '.stt', function () {
            let value = parseInt($(this).val(), 10);

            if (isNaN(value) || value < 1) {
                $(this).val(1);
            }
        });

        $('#imageUploads').on('change', function (event) {
            let countProductImage = parseInt(document.getElementById('countProductImage').value);
            countProductImage += 1;
            const preview = $('#previewImageUploads');
            preview.empty();
            const files = event.target.files;
            $.each(files, function (i, file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                const wrapper = $('<div>').css({
                    display: 'inline-flex',
                    'flex-direction': 'column',
                    'align-items': 'center',
                    margin: '5px'
                });

                const img = $('<img>')
                    .attr('src', e.target.result)
                    .css({
                        width: '100px',
                        height: '100px',
                        border: '1px solid #ccc',
                        'object-fit': 'cover',
                        'border-radius': '5px'
                    });

                const sortInput = $('<input>')
                    .attr({
                        type: 'number',
                        name: 'sttProductImage[]',
                        min: 1,
                        value: preview.children().length + countProductImage
                    })
                    .css({
                        width: '100px',
                        'margin-top': '5px',
                    })
                    .addClass(
                        'form-control stt'
                    );
                const idInput = $('<input>')
                    .attr({
                        type: 'hidden',
                        name: 'idProductImage[]',
                        value: ''
                    })
                    .addClass(
                        'form-control stt'
                    );

                wrapper.append(img);
                wrapper.append(sortInput);
                wrapper.append(idInput);

                preview.append(wrapper);
            };
                reader.readAsDataURL(file);
            });
        });
    </script>
@endsection
