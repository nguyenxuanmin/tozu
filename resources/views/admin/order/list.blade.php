@extends('admin.layouts.master-page')

@section('title')
    Đơn hàng
@endsection

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Đơn hàng</h3></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                      <li class="breadcrumb-item"><a href="{{route('admin')}}">Dashboard</a></li>
                      <li class="breadcrumb-item active" aria-current="page">Đơn hàng</li>
                    </ol>
                  </div>
            </div>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-md-4 mb-3">
                    <form action="{{route('search_order')}}">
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
                        <th scope="col" width="100px">Mã đơn hàng</th>
                        <th scope="col">Họ và tên</th>
                        <th scope="col" width="150px">Số điện thoại</th>
                        <th scope="col" width="250px">Email</th>
                        <th scope="col" width="150px">Tổng tiền</th>
                        <th scope="col" width="150px">Ngày mua</th>
                        <th scope="col" width="200px" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @if (count($orders) == 0)
                        <tr>
                            <td valign="middle" class="text-center" colspan="8">Không có dữ liệu</td>
                        </tr>
                    @endif
                    @foreach ($orders as $key => $order)
                        <tr>
                            <td valign="middle" class="text-center">{{$key+1}}</td>
                            <td valign="middle">{{$order->code}}</td>
                            <td valign="middle">{{$order->receiver_name}}</td>
                            <td valign="middle">{{$order->receiver_phone}}</td>
                            <td valign="middle">{{$order->receiver_email}}</td>
                            <td valign="middle">{{number_format($order->total, 0, ',', '.')}}</td>
                            <td valign="middle">{{$order->created_at->format('d/m/Y')}}</td>
                            <td valign="middle" class="text-center">
                                <a href="{{route('view_order',[$order->id])}}" class="btn btn-outline-info" title="Xem"><i class="fa-solid fa-eye"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{$orders->appends(['search' => $infoSearch])->links('admin.layouts.pagination')}}
        </div>
    </div>
@endsection
