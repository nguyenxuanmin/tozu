@extends('admin.layouts.master-page')

@section('title')
    Dự án
@endsection

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Dự án</h3></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                      <li class="breadcrumb-item"><a href="{{route('admin')}}">Dashboard</a></li>
                      <li class="breadcrumb-item active" aria-current="page">Dự án</li>
                    </ol>
                  </div>
            </div>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="mb-3">
                <a class="btn btn-outline-primary" href="{{route('add_project')}}" title="Thêm">Thêm</a>
            </div>
            <div class="row">
                <div class="col-12 col-md-4 mb-3">
                    <form action="{{route('search_project')}}">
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
                        <th scope="col">Tiêu đề</th>
                        <th scope="col" width="150px">Ngày tạo</th>
                        <th scope="col" width="350px" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @if (count($projects) == 0)
                        <tr>
                            <td valign="middle" class="text-center" colspan="5">Không có dữ liệu</td>
                        </tr>
                    @endif
                    @foreach ($projects as $key => $project)
                        <tr>
                            <td valign="middle" class="text-center">{{$key+1}}</td>
                            <td valign="middle" class="text-center">
                                @if (!empty($project->image))
                                    <img src="{{ asset(config('app.upload_url') . '/projects/' . basename($project->image)) }}" alt="{{$project->name}}" class="object-fit-cover" style="max-width: 100%; max-height: 100px;">
                                @else
                                    <img src="{{asset('library/admin/default-image.png')}}" alt="{{$project->name}}" style="max-width: 100%; max-height: 100px;">
                                @endif
                            </td>
                            <td valign="middle">{{$project->title}}</td>
                            <td valign="middle">{{$project->created_at->format('d/m/Y')}}</td>
                            <td valign="middle" class="text-center">
                                <a href="{{route('edit_project',[$project->id])}}" class="btn btn-outline-info" title="Sửa"><i class="fa-solid fa-pen-to-square"></i></a>
                                <button class="btn btn-outline-danger" title="Xóa" onclick="deleteItem({{$project->id}},'dự án','{{route('delete_project')}}');"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{$projects->appends(['search' => $infoSearch])->links('admin.layouts.pagination')}}
        </div>
    </div>
@endsection
