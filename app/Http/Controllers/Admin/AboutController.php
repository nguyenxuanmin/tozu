<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\About;

class AboutController extends Controller
{
    public function show(){
        $titlePage = "Giới thiệu";
        $about = About::first();
        return view('admin.about.main',[
            'titlePage' => $titlePage,
            'about' => $about
        ]);
    }

    public function save(Request $request){
        $id = $request->id;
        $content = $request->content;

        if (!empty($id)) {
            $about = About::find($request->id);
        }else{
            $about = new About();
        }
        
        $about->content = $content;
        $about->save();

        return response()->json([
            'success' => true,
            'message' => ""
        ]);
    }
}
