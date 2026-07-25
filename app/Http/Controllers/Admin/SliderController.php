<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use App\Services\AdminService;

class SliderController extends Controller
{
    public function __construct()
    {
        $this->adminService = new AdminService;
    }

    public function show(){
        $sliders = Slider::orderBy('title','asc')->paginate(20);
        return view('admin.slider.list',[
            'sliders' => $sliders
        ]);
    }

    public function add(){
        $titlePage = "Thêm slider";
        $action = "add";
        return view('admin.slider.main',[
            'titlePage' => $titlePage,
            'action' => $action
        ]);
    }

    public function edit($id){
        $titlePage = "Sửa slider";
        $action = "edit";
        $slider = Slider::find($id);
        return view('admin.slider.main',[
            'titlePage' => $titlePage,
            'action' => $action,
            'slider' => $slider
        ]);
    }

    public function save(Request $request){
        $title = $request->title;
        if (isset($_FILES["image"])) {
            $image = $_FILES["image"]["name"];
        }else{
            $image = "";
        }
         if (isset($_FILES["image_mobile"])) {
            $imageMobile = $_FILES["image_mobile"]["name"];
        }else{
            $imageMobile = "";
        }
        $action = $request->action;

        if($action == "edit"){
            $slider = Slider::find($request->id);
        }else{
            if (empty($image)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hình ảnh slider không được để trống.'
                ]);
            }
            $slider = new Slider();
        }

        if (!empty($image)) {
            if($action == "edit"){
                if (app()->environment('local')) {
                    $imagePath = public_path('storage/sliders/' . $slider->image);
                } else {
                    $imagePath = rtrim(env('SHARED_UPLOAD_PATH'), '/') . '/sliders/' . $slider->image;
                }
                if (file_exists($imagePath) && is_file($imagePath)) {
                    unlink($imagePath);
                }
            }
            $messageError = $this->adminService->generateImage($_FILES["image"],'sliders');
            if($messageError != ""){
                return response()->json([
                    'success' => false,
                    'message' => $messageError
                ]);
            }
        }else{
            $image = $slider->image;
        }

        if (!empty($imageMobile)) {
            if($action == "edit"){
                if (app()->environment('local')) {
                    $imagePath = public_path('storage/sliders/' . $slider->image_mobile);
                } else {
                    $imagePath = rtrim(env('SHARED_UPLOAD_PATH'), '/') . '/sliders/' . $slider->image_mobile;
                }
                if (file_exists($imagePath) && is_file($imagePath)) {
                    unlink($imagePath);
                }
            }
            $messageError = $this->adminService->generateImage($_FILES["image_mobile"],'sliders');
            if($messageError != ""){
                return response()->json([
                    'success' => false,
                    'message' => $messageError
                ]);
            }
        }else{
            $imageMobile = $slider->image_mobile;
        }
        
        $slider->title = $title;
        $slider->image = $image;
        $slider->image_mobile = $imageMobile;
        $slider->save();

        return response()->json([
            'success' => true,
            'message' => ""
        ]);
    }

    public function delete(Request $request){
        $slider = Slider::find($request->id);
        if (app()->environment('local')) {
            $imagePath = public_path('storage/sliders/' . $slider->image);
        } else {
            $imagePath = rtrim(env('SHARED_UPLOAD_PATH'), '/') . '/sliders/' . $slider->image;
        }
        if (file_exists($imagePath) && is_file($imagePath)) {
            unlink($imagePath);
        }
        $slider->delete();
        return response()->json([
            'success' => true
        ]);
    }
}
