<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Services\AdminService;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductImageDraft;
use App\Models\ProductDetail;
use App\Models\ProductDetailDraft;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->adminService = new AdminService;
    }

    public function show(){
        $products = Product::with(['category'])->orderBy('created_at','desc')->paginate(20);
        return view('admin.product.list',[
            'products' => $products,
            'infoSearch' => ''
        ]);
    }

    public function add(){
        $titlePage = "Thêm sản phẩm";
        $action = "add";
        $categories = Category::orderBy('name','asc')->get();
        return view('admin.product.main',[
            'titlePage' => $titlePage,
            'action' => $action,
            'categories' => $categories
        ]);
    }

    public function edit($id){
        $titlePage = "Sửa sản phẩm";
        $action = "edit";
        $product = Product::with(['productImages','productDetails'])->find($id);
        $categories = Category::orderBy('name','asc')->get();
        $productImages = $product->productImages;
        $productDetails = $product->productDetails;
        return view('admin.product.main',[
            'titlePage' => $titlePage,
            'action' => $action,
            'product' => $product,
            'categories' => $categories,
            'productImages' => $productImages,
            'productDetails' => $productDetails
        ]);
    }

    public function copy($id){
        $titlePage = "Thêm sản phẩm";
        $action = "copy";
        $product = Product::with(['productImages','productDetails','productDetailDrafts','productImageDrafts'])->find($id);
        $product->code = $product->code . ' Copy';
        $product->name = $product->name . ' Copy';
        $categories = Category::orderBy('name','asc')->get();
        
        if($product->productDetailDrafts->isEmpty()){
            foreach ($product->productDetails as $item) {
                $productDetailDraft = new ProductDetailDraft(); 
                $productDetailDraft->sort_order = $item->sort_order;
                $productDetailDraft->title = $item->title;
                $productDetailDraft->description = $item->description;
                $productDetailDraft->product_id = $item->product_id;
                $productDetailDraft->save();
            }
        }

        if($product->productImageDrafts->isEmpty()){
            foreach ($product->productImages as $item) {
                if (app()->environment('local')) {
                    $uploadDir = public_path('storage/products/');
                } else {
                    $uploadDir = rtrim(env('SHARED_UPLOAD_PATH'), '/') . '/products/';
                }
                $oldPath = $uploadDir . $item->image;
                $extension = pathinfo($item->image, PATHINFO_EXTENSION);
                $nameImage = pathinfo($item->image, PATHINFO_FILENAME);
                $newImage = 'copy_' . $nameImage . '.' . $extension;
                $newPath = $uploadDir . $newImage;
                if (file_exists($oldPath)) {
                    copy($oldPath, $newPath);
                }
                $productImageDraft = new ProductImageDraft();
                $productImageDraft->sort_order = $item->sort_order;
                $productImageDraft->image = $newImage;
                $productImageDraft->product_id = $item->product_id;
                $productImageDraft->save();
            }
        }
        $product->load(['productImageDrafts', 'productDetailDrafts']);
        $productImages = $product->productImageDrafts;
        $productDetails = $product->productDetailDrafts;
        
        return view('admin.product.main',[
            'titlePage' => $titlePage,
            'action' => $action,
            'product' => $product,
            'categories' => $categories,
            'productImages' => $productImages,
            'productDetails' => $productDetails
        ]);
    }

    public function save(Request $request){
        $code = trim($request->code);
        $name = trim($request->name);
        $slug = Str::slug($name);
        $price = (int) str_replace('.', '', $request->input('price', '0'));
        $discount = (int) str_replace('.', '', $request->input('discount', '0'));
        $categoryId = $request->category;
        $content = $request->content;
        $action = $request->action;
        if (isset($_FILES["image"])) {
            $image = $_FILES["image"]["name"];
        }else{
            $image = "";
        }
        $idProductImages = $request->input('idProductImage');
        $sttProductImages = $request->input('sttProductImage');
        $productImages = $request->file('productImage');
        $countProductDetail = $request->countProductDetail;
        $idProductDetails = $request->input('idProductDetail');
        $titleProductDetails = $request->input('titleProductDetail');
        $descProductDetails = $request->input('descProductDetail');
        $isFeatured =  $request->has('is_featured');
        
        if (empty($code)) {
            return response()->json([
                'success' => false,
                'message' => 'Mã sản phẩm không được để trống.'
            ]);
        }
        if (empty($name)) {
            return response()->json([
                'success' => false,
                'message' => 'Tên sản phẩm không được để trống.'
            ]);
        }

        if($action == "edit"){
            $productNameExist = Product::where('slug',$slug)->where('id','<>',$request->id)->first();
            $productCodeExist = Product::where('code',$code)->where('id','<>',$request->id)->first();
        }else{
            $productNameExist = Product::where('slug',$slug)->first();
            $productCodeExist = Product::where('code',$code)->first();
        }

        if (isset($productCodeExist)) {
            return response()->json([
                'success' => false,
                'message' => 'Mã sản phẩm đã tồn tại.'
            ]);
        }
        
        if (isset($productNameExist)) {
            return response()->json([
                'success' => false,
                'message' => 'Tên sản phẩm đã tồn tại.'
            ]);
        }

        if (empty($categoryId)) {
            return response()->json([
                'success' => false,
                'message' => 'Danh mục sản phẩm không được để trống.'
            ]);
        }

        if($action == "edit"){
            $product = Product::find($request->id);
        }else{
            $product = new Product();
        }

        if($action == "copy"){
            $productCopy = Product::find($request->id);
            if (!empty($image)) {
                $messageError = $this->adminService->generateImage($_FILES["image"],'products');
                if($messageError != ""){
                    return response()->json([
                        'success' => false,
                        'message' => $messageError
                    ]);
                }
            }else{
                if (app()->environment('local')) {
                    $uploadDir = public_path('storage/products/');
                } else {
                    $uploadDir = rtrim(env('SHARED_UPLOAD_PATH'), '/') . '/products/';
                }
                $oldPath = $uploadDir . $productCopy->image;
                $extension = pathinfo($productCopy->image, PATHINFO_EXTENSION);
                $nameImage = pathinfo($productCopy->image, PATHINFO_FILENAME);
                $newImage = 'copy_' . $nameImage . '.' . $extension;
                $newPath = $uploadDir . $newImage;
                if (file_exists($oldPath)) {
                    copy($oldPath, $newPath);
                }
                $image = $newImage;
            }
        }else{
            if (!empty($image)) {
                if (app()->environment('local')) {
                    $imagePath = public_path('storage/products/' . $product->image);
                } else {
                    $imagePath = rtrim(env('SHARED_UPLOAD_PATH'), '/') . '/products/' . $product->image;
                }
                if (file_exists($imagePath) && is_file($imagePath)) {
                    unlink($imagePath);
                }
                $messageError = $this->adminService->generateImage($_FILES["image"],'products');
                if($messageError != ""){
                    return response()->json([
                        'success' => false,
                        'message' => $messageError
                    ]);
                }
            }else{
                $image = $product->image;
            }
        }
        
        $product->code = $code;
        $product->name = $name;
        $product->slug = $slug;
        $product->category_id = $categoryId;
        $product->content = $content;
        $product->image = $image;
        $product->price = $price;
        $product->discount = $discount;
        $product->is_featured = $isFeatured;
        $product->save();
        
        if (isset($idProductImages)) {
            foreach ($idProductImages as $key => $item) {
                if (isset($item)) {
                    if ($action == 'copy') {
                        $productImageDraft = ProductImageDraft::find($item);
                        $fileProductImage = new ProductImage();
                        $fileProductImage->image = $productImageDraft->image;
                    } else {
                        $fileProductImage = ProductImage::find($item);
                    }
                }else{
                    $fileProductImage = new ProductImage();
                    $file = $productImages[$key];
                    if ($file->isValid()) {
                        $nameFile = $file->getClientOriginalName();
                        $typeFile = $file->getClientOriginalExtension();
                        $nameOnly = pathinfo($nameFile, PATHINFO_FILENAME);
                        $newNameFile = time() . '_' . $nameOnly . '.' . $typeFile;
                        if (app()->environment('local')) {
                            $uploadDir = public_path('storage/products/');
                        } else {
                            $uploadDir = rtrim(env('SHARED_UPLOAD_PATH'), '/') . '/products/';

                        }
                        if (!file_exists($uploadDir)) {
                            mkdir($uploadDir, 0777, true);
                        }
                        $file->move($uploadDir, $newNameFile);
                        $fileProductImage->image = $newNameFile;
                    }
                }
                $fileProductImage->sort_order = trim($sttProductImages[$key]);
                $fileProductImage->product_id = $product->id;
                $fileProductImage->save();
            }
        }

        $sttProductDetail = 0;
        for ($i=0; $i < $countProductDetail; $i++) {
            $titleProductDetail = trim($titleProductDetails[$i]);
            $descProductDetail = trim($descProductDetails[$i]);
            $idProductDetail = $idProductDetails[$i];
            if (!empty($titleProductDetail) && !empty($descProductDetail)) {
                $sttProductDetail += 1;
                if (!empty($idProductDetail)) {
                    if ($action == 'copy') {
                        $productDetail = new ProductDetail();
                    } else {
                        $productDetail = ProductDetail::find($idProductDetail);
                    }
                }else{
                    $productDetail = new ProductDetail();
                }
                $productDetail->sort_order = $sttProductDetail;
                $productDetail->title = $titleProductDetail;
                $productDetail->description = $descProductDetail;
                $productDetail->product_id = $product->id;
                $productDetail->save();
            }
        }

        if ($action == 'copy') {
            ProductDetailDraft::where('product_id',$request->id)->delete();
            ProductImageDraft::where('product_id',$request->id)->delete();
        }

        return response()->json([
            'success' => true,
            'message' => ""
        ]);
    }

    public function delete(Request $request){
        $product = Product::with('productImages')->find($request->id);
        if (app()->environment('local')) {
            $imagePath = public_path('storage/products/' . $product->image);
        } else {
            $imagePath = rtrim(env('SHARED_UPLOAD_PATH'), '/') . '/products/' . $product->image;
        }
        if (file_exists($imagePath) && is_file($imagePath)) {
            unlink($imagePath);
        }
        foreach ($product->productImages as $item) {
            if (app()->environment('local')) {
                $imagePath = public_path('storage/products/' . $item->image);
            } else {
                $imagePath = rtrim(env('SHARED_UPLOAD_PATH'), '/') . '/products/' . $item->image;
            }
            if (file_exists($imagePath) && is_file($imagePath)) {
                unlink($imagePath);
            }
        }
        $product->delete();

        return response()->json([
            'success' => true
        ]);
    }

    public function search(Request $request){
        $infoSearch = $request->search;
        $products = Product::with(['category'])
        ->where('name','LIKE','%'.$infoSearch.'%')
        ->orWhere('code','LIKE','%'.$infoSearch.'%')
        ->orderBy('created_at','desc')->paginate(20);

        return view('admin.product.list',[
            'infoSearch' => $infoSearch,
            'products' => $products
        ]);
    }

    public function deleteProductImage(Request $request){
        if ($request->action == 'copy') {
            $productImage = ProductImageDraft::find($request->id);
        } else {
            $productImage = ProductImage::find($request->id);
        }
        if (app()->environment('local')) {
            $imagePath = public_path('storage/products/' . $productImage->image);
        } else {
            $imagePath = rtrim(env('SHARED_UPLOAD_PATH'), '/') . '/products/' . $productImage->image;
        }
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        $productImage->delete();
        return response()->json([
            'success' => true
        ]);
    }
}
