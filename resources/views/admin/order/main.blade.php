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
                        <li class="breadcrumb-item"><a href="{{route('list_order')}}">Đơn hàng</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{$titlePage}}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="card card-primary card-outline mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Mã đơn hàng</label>
                                <input type="text" class="form-control" name="code" value="{{$order->code}}" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Họ và tên</label>
                                <input type="text" class="form-control" name="name" value="{{$order->receiver_name}}" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Số điện thoại</label>
                                <input type="text" class="form-control" name="phone" value="{{$order->receiver_phone}}" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="text" class="form-control" name="email" value="{{$order->receiver_email}}" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Thành phố</label>
                                <input type="text" class="form-control" name="city" value="{{$order->receiver_city}}" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tổng tiền</label>
                                <input type="text" class="form-control" name="total" value="{{number_format($order->total, 0, ',', '.')}}" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Địa chỉ</label>
                                <input type="text" class="form-control" name="address" value="{{$order->receiver_address}}" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nội dung</label>
                                <textarea name="content" rows="3" class="form-control" readonly>{{$order->note}}</textarea>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Danh sách sản phẩm</h3>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table m-0" role="table">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Code</th>
                                                    <th scope="col">Tên sản phẩm</th>
                                                    <th scope="col" class="text-center">Số lượng</th>
                                                    <th scope="col" class="text-center">Giá</th>
                                                    <th scope="col" class="text-center">Thành tiền</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($order->orderItems as $orderItem)
                                                    <tr>
                                                        <td>
                                                            {{$orderItem->product->code}}
                                                        </td>
                                                        <td>{{$orderItem->product->name}}</td>
                                                        <td class="text-center">{{$orderItem->quantity}}</td>
                                                        <td class="text-center">{{number_format($orderItem->price, 0, ',', '.')}}</td>
                                                        <td class="text-center">{{number_format($orderItem->subtotal, 0, ',', '.')}}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-3 text-end">
                            <a href="{{route('list_order')}}" class="btn btn-dark">Trở lại</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
