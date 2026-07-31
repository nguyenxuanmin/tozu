<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductDetail;
use App\Models\ProductDetailDraft;

class ProductDetailController extends Controller
{
    public function show($id){
        $product = Product::find($id);
        $titlePage = "Thông số kỹ thuật";
        $productDetail = ProductDetail::where('product_id',$product->id)
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();
        return view('admin.product-detail.main',[
            'titlePage' => $titlePage,
            'product' => $product,
            'productDetail' => $productDetail
        ]);
    }

    public function save(Request $request){
        $productId = $request->product_id;
        $countProductDetail = $request->countProductDetail;
        $sttProductDetails = $request->input('sttProductDetail');
        $idProductDetails = $request->input('idProductDetail');
        $titleProductDetails = $request->input('titleProductDetail');
        $descProductDetails = $request->input('descProductDetail');

        for ($i=0; $i < $countProductDetail; $i++) {
            $sttProductDetail = trim($sttProductDetails[$i]);
            $titleProductDetail = trim($titleProductDetails[$i]);
            $descProductDetail = trim($descProductDetails[$i]);
            $idProductDetail = $idProductDetails[$i];
            if (!empty($titleProductDetail) && !empty($descProductDetail)) {
                if (!empty($idProductDetail)) {
                    $productDetail = ProductDetail::find($idProductDetail);
                }else{
                    $productDetail = new ProductDetail();
                }

                $productDetail->sort_order = $sttProductDetail;
                $productDetail->title = $titleProductDetail;
                $productDetail->description = $descProductDetail;
                $productDetail->product_id = $productId;
                $productDetail->save();
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'Vui không để trống thông số và chi tiết'
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => ''
        ]);
    }

    public function delete(Request $request){
        if ($request->action == 'copy') {
            $productDetail = ProductDetailDraft::find($request->id);
        } else {
            $productDetail = ProductDetail::find($request->id);
        }
        $productDetail->delete();

        return response()->json([
            'success' => true
        ]);
    }
}
