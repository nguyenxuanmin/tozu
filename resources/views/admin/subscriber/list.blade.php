@extends('admin.layouts.master-page')

@section('title')
    Đăng ký nhận tin
@endsection

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Đăng ký nhận tin</h3></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                      <li class="breadcrumb-item"><a href="{{route('admin')}}">Dashboard</a></li>
                      <li class="breadcrumb-item active" aria-current="page">Đăng ký nhận tin</li>
                    </ol>
                  </div>
            </div>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-md-4 mb-3">
                    <form action="{{route('search_subscriber')}}">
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
                        <th scope="col">Email</th>
                        <th scope="col" width="150px">Ngày đăng ký</th>
                        <th scope="col" width="200px" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @if (count($subscribers) == 0)
                        <tr>
                            <td valign="middle" class="text-center" colspan="4">Không có dữ liệu</td>
                        </tr>
                    @endif
                    @foreach ($subscribers as $key => $subscriber)
                        <tr>
                            <td valign="middle" class="text-center">{{$key+1}}</td>
                            <td valign="middle">{{$subscriber->email}}</td>
                            <td valign="middle">{{$subscriber->created_at->format('d/m/Y')}}</td>
                            <td valign="middle" class="text-center">
                                <button class="btn btn-outline-danger" title="Xóa" onclick="deleteItem({{$subscriber->id}},'đăng ký nhận tin','{{route('delete_subscriber')}}');"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{$subscribers->appends(['search' => $infoSearch])->links('admin.layouts.pagination')}}
        </div>
    </div>
@endsection
