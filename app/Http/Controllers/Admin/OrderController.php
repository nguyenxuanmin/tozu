<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function show(){
        $orders = Order::orderBy('created_at','desc')->paginate(20);
        return view('admin.order.list',[
            'orders' => $orders,
            'infoSearch' => ''
        ]);
    }

    public function view($id){
        $order = Order::with('orderItems')->find($id);
        $titlePage = "Đơn hàng {$order->code}";
        return view('admin.order.main',[
            'titlePage' => $titlePage,
            'order' => $order
        ]);
    }

    public function search(Request $request){
        $infoSearch = $request->search;
        $orders = Order::where('receiver_name','LIKE','%'.$infoSearch.'%')
        ->orWhere('receiver_phone','LIKE','%'.$infoSearch.'%')
        ->orWhere('receiver_email','LIKE','%'.$infoSearch.'%')
        ->orWhere('code','LIKE','%'.$infoSearch.'%')
        ->orderBy('created_at','desc')->paginate(20);

        return view('admin.order.list',[
            'infoSearch' => $infoSearch,
            'orders' => $orders
        ]);
    }
}
