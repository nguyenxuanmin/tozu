<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Services\AdminService;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->adminService = new AdminService;
    }

    public function show(){
        $categories = Category::orderBy('name','asc')->paginate(20);
        return view('admin.category.list',[
            'categories' => $categories,
            'infoSearch' => ''
        ]);
    }

    public function add(){
        $titlePage = "Thêm danh mục sản phẩm";
        $action = "add";
        return view('admin.category.main',[
            'titlePage' => $titlePage,
            'action' => $action
        ]);
    }

    public function edit($id){
        $titlePage = "Sửa danh mục sản phẩm";
        $action = "edit";
        $category = Category::find($id);
        return view('admin.category.main',[
            'titlePage' => $titlePage,
            'action' => $action,
            'category' => $category
        ]);
    }

    public function save(Request $request){
        $name = $request->name;
        $slug = Str::slug($name);
        $action = $request->action;
        if (isset($_FILES["image"])) {
            $image = $_FILES["image"]["name"];
        }else{
            $image = "";
        }

        if (empty($name)) {
            return response()->json([
                'success' => false,
                'message' => 'Tên danh mục sản phẩm không được để trống.'
            ]);
        }

        if($action == "edit"){
            $categoryExist = Category::where('slug',$slug)->where('id','<>',$request->id)->first();
        }else{
            $categoryExist = Category::where('slug',$slug)->first();
        }
        
        if (isset($categoryExist)) {
            return response()->json([
                'success' => false,
                'message' => 'Tên danh mục sản phẩm đã tồn tại.'
            ]);
        }

        if($action == "edit"){
            $category = Category::find($request->id);
        }else{
            $category = new Category();
        }

        if (!empty($image)) {
            if($action == "edit"){
                if (app()->environment('local')) {
                    $imagePath = public_path('storage/categories/' . $category->image);
                } else {
                    $imagePath = base_path('../public_html/storage/categories/' . $category->image);
                }
                if (file_exists($imagePath) && is_file($imagePath)) {
                    unlink($imagePath);
                }
            }
            $messageError = $this->adminService->generateImage($_FILES["image"],'categories');
            if($messageError != ""){
                return response()->json([
                    'success' => false,
                    'message' => $messageError
                ]);
            }
        }else{
            $image = $category->image;
        }
        
        $category->name = $name;
        $category->slug = $slug;
        $category->image = $image;
        $category->save();

        return response()->json([
            'success' => true,
            'message' => ""
        ]);
    }

    public function delete(Request $request){
        $category = Category::with('products')->find($request->id);
        if (app()->environment('local')) {
            $imagePath = public_path('storage/categories/' . $category->image);
        } else {
            $imagePath = base_path('../public_html/storage/categories/' . $category->image);
        }
        if (file_exists($imagePath) && is_file($imagePath)) {
            unlink($imagePath);
        }
        foreach ($category->products as $item) {
            if (app()->environment('local')) {
                $imagePath = public_path('storage/products/' . $item->image);
            } else {
                $imagePath = base_path('../public_html/storage/products/' . $item->image);
            }
            if (file_exists($imagePath) && is_file($imagePath)) {
                unlink($imagePath);
            }
        }
        $category->delete();
        return response()->json([
            'success' => true
        ]);
    }

    public function search(Request $request){
        $infoSearch = $request->search;
        $categories = Category::where('name','LIKE','%'.$infoSearch.'%')->orderBy('name','asc')->paginate(20);
        return view('admin.category.list',[
            'infoSearch' => $infoSearch,
            'categories' => $categories
        ]);
    }
}
