<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscriber;

class SubscriberController extends Controller
{
    public function show(){
        $subscribers = Subscriber::orderBy('created_at','desc')->paginate(20);
        return view('admin.subscriber.list',[
            'subscribers' => $subscribers,
            'infoSearch' => ''
        ]);
    }

    public function delete(Request $request){
        $subscriber = Subscriber::find($request->id);
        $subscriber->delete();
        return response()->json([
            'success' => true
        ]);
    }

    public function search(Request $request){
        $infoSearch = $request->search;
        $subscribers = Subscriber::where('email','LIKE','%'.$infoSearch.'%')
        ->orderBy('created_at','desc')->paginate(20);

        return view('admin.subscriber.list',[
            'infoSearch' => $infoSearch,
            'subscribers' => $subscribers
        ]);
    }
}
