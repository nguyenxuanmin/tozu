@extends('admin.layouts.master-page')

@section('title')
    Sản phẩm
@endsection

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Sản phẩm</h3></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                      <li class="breadcrumb-item"><a href="{{route('admin')}}">Dashboard</a></li>
                      <li class="breadcrumb-item active" aria-current="page">Sản phẩm</li>
                    </ol>
                  </div>
            </div>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="mb-3">
                <a class="btn btn-outline-primary" href="{{route('add_product')}}" title="Thêm">Thêm</a>
            </div>
            <div class="row">
                <div class="col-12 col-md-4 mb-3">
                    <form action="{{route('search_product')}}">
                        <div class="input-group">
                            <input type="search" name="search" class="form-control form-control" placeholder="Tìm kiếm" value="{{$infoSearch}}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-outline-dark">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-12 col-md-8"></div>
            </div>
            <table class="table">
                <thead class="table-dark">
                    <tr>
                        <th scope="col" width="80px" class="text-center">STT</th>
                        <th scope="col" width="100px"></th>
                        <th scope="col" width="150px">Mã sản phẩm</th>
                        <th scope="col">Tên sản phẩm</th>
                        <th scope="col" width="300px">Danh mục</th>
                        <th scope="col" width="150px">Giá</th>
                        <th scope="col" width="350px" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @if (count($products) == 0)
                        <tr>
                            <td valign="middle" class="text-center" colspan="7">Không có dữ liệu</td>
                        </tr>
                    @endif
                    @foreach ($products as $key => $product)
                        @php
                            if ($product->discount > 0 && $product->discount < $product->price) {
                                $price = $product->discount;
                            } else {
                                $price = $product->price;
                            }
                            
                        @endphp
                        <tr>
                            <td valign="middle" class="text-center">{{$key+1}}</td>
                            <td valign="middle" class="text-center">
                                @if (!empty($product->image))
                                    <img src="{{ asset(config('app.upload_url') . '/products/' . basename($product->image)) }}" alt="{{$product->name}}" class="object-fit-cover" style="max-width: 100%; max-height: 100px;">
                                @else
                                    <img src="{{asset('library/admin/default-image.png')}}" alt="{{$product->name}}" style="max-width: 100%; max-height: 100px;">
                                @endif
                            </td>
                            <td valign="middle">@if(empty($product->code)) Đang cập nhật @else{{$product->code}}@endif</td>
                            <td valign="middle">{{$product->name}}</td>
                            <td valign="middle">{{$product->category->name}}</td>
                            <td valign="middle">{{number_format($price, 0, ',', '.')}}</td>
                            <td valign="middle" class="text-center">
                                <a href="{{route('product_detail',[$product->id])}}" class="btn btn-outline-success" title="Thông số kỹ thuật">Thông số kỹ thuật</a>
                                <a href="{{route('copy_product',[$product->id])}}" class="btn btn-outline-warning" title="Sao chép"><i class="fa-solid fa-copy"></i></a>
                                <a href="{{route('edit_product',[$product->id])}}" class="btn btn-outline-info" title="Sửa"><i class="fa-solid fa-pen-to-square"></i></a>
                                <button class="btn btn-outline-danger" title="Xóa" onclick="deleteItem({{$product->id}},'sản phẩm','{{route('delete_product')}}');"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{$products->appends(['search' => $infoSearch])->links('admin.layouts.pagination')}}
        </div>
    </div>
@endsection
