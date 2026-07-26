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
                <form id="submitForm" data-url-submit="{{route('save_product_detail')}}" data-url-complete="{{route('list_product')}}">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-md-5">
                                <div class="mb-3">
                                    <label class="form-label">Mã sản phẩm</label>
                                    <input type="text" class="form-control" name="code" value="{{$product->code}}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tên sản phẩm</label>
                                    <input type="text" class="form-control" name="name" value="{{$product->name}}" readonly>
                                </div>
                            </div>
                            <div class="col-12 col-md-7">
                                <div class="card card-success card-outline mb-4">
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
                                            @if (count($productDetail) <= 0)
                                                <div class="row mb-2 product-detail-row">
                                                    <div class="col-2">
                                                        <input type="number" class="form-control" name="sttProductDetail[]" value="1" min='1'>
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
                                                @foreach ($productDetail as $key => $item)
                                                    <div class="row mb-2 product-detail-row">
                                                        <div class="col-2">
                                                            <input type="number" class="form-control" name="sttProductDetail[]" value="@if($item->sort_order > 0){{$item->sort_order}}@else{{$key}}@endif" min='1'>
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
                            <div class="col-12 mb-3 text-end">
                                <button class="btn btn-primary">Lưu</button>
                                <a href="{{route('list_product')}}" class="btn btn-dark">Trở lại</a>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="product_id" value="{{$product->id}}">
                    <input type="hidden" name="countProductDetail" id="countProductDetail" value="@if(count($productDetail) > 0){{count($productDetail)}}@else{{1}}@endif">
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
                    <input type="number" class="form-control" name="sttProductDetail[]" value="${countProductDetail}" min='1'>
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

        $(document).on('blur', 'input[name="sttProductDetail[]"]', function () {
            let value = parseInt($(this).val(), 10);

            if (isNaN(value) || value < 1) {
                $(this).val(1);
            }
        });
    </script>
@endsection
