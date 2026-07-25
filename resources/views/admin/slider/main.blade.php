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
                        <li class="breadcrumb-item"><a href="{{route('list_slider')}}">Slider</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{$titlePage}}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="card card-primary card-outline mb-4">
                <form id="submitForm" enctype="multipart/form-data" data-url-submit="{{route('save_slider')}}" data-url-complete="{{route('list_slider')}}">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Tiêu đề</label>
                                    <input type="text" class="form-control mb-3" name="title" value="@if (isset($slider)){{$slider->title}}@endif">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Hình ảnh laptop <font style="color: red;">(1920 x 1080)</font></label>
                                    <input type="file" class="form-control mb-3" name="image" id="imageUpload" accept="image/*">
                                    <div class="imageContent">
                                        <img id="imageContent" src="@if (isset($slider) && !empty($slider->image)){{ asset(config('app.upload_url') . '/sliders/' . basename($slider->image)) }}@else{{asset('library/admin/default-image.png')}}@endif" alt="Image preview" style="max-width: 100%; max-height: 300px;">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Hình ảnh mobile <font style="color: red;">(750 × 938)</font></label>
                                    <input type="file" class="form-control mb-3" name="image_mobile" id="imageMobileUpload" accept="image/*">
                                    <div class="imageMobileContent">
                                        <img id="imageMobileContent" src="@if (isset($slider) && !empty($slider->image_mobile)){{ asset(config('app.upload_url') . '/sliders/' . basename($slider->image_mobile)) }}@else{{asset('library/admin/default-image.png')}}@endif" alt="Image preview" style="max-width: 100%; max-height: 200px;">
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mb-3 text-end">
                                @if ($action == 'add')
                                    <button class="btn btn-primary">Thêm</button>
                                @else
                                    <button class="btn btn-info">Cập nhật</button>
                                @endif
                                <a href="{{route('list_slider')}}" class="btn btn-dark">Trở lại</a>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="action" value="{{$action}}">
                    <input type="hidden" name="id" value="@if (isset($slider)){{$slider->id}}@endif">
                </form>
            </div>
        </div>
    </div>
@endsection
