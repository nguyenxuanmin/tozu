<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Policy;

class PolicyController extends Controller
{
    public function show(){
        $infoSearch = "";
        $policies = Policy::orderBy('title','asc')->paginate(20);
        return view('admin.policy.list',[
            'infoSearch' => $infoSearch,
            'policies' => $policies
        ]);
    }

    public function add(){
        $titlePage = "Thêm chính sách";
        $action = "add";
        return view('admin.policy.main',[
            'titlePage' => $titlePage,
            'action' => $action
        ]);
    }

    public function edit($id){
        $titlePage = "Sửa chính sách";
        $action = "edit";
        $policy = Policy::find($id);
        return view('admin.policy.main',[
            'titlePage' => $titlePage,
            'action' => $action,
            'policy' => $policy
        ]);
    }

    public function save(Request $request){
        $title = trim($request->title);
        $slug = Str::slug($title);
        $content = $request->content;
        $action = $request->action;

        if (empty($title)) {
            return response()->json([
                'success' => false,
                'message' => 'Tiêu đề không được để trống.'
            ]);
        }

        if($action == "edit"){
            $policyTitleExist = Policy::where('slug',$slug)->where('id','<>',$request->id)->first();
        }else{
            $policyTitleExist = Policy::where('slug',$slug)->first();
        }

        if (isset($policyTitleExist)) {
            return response()->json([
                'success' => false,
                'message' => 'Tiêu đề chính sách đã tồn tại.'
            ]);
        }

        if($action == "edit"){
            $policy = Policy::find($request->id);
        }else{
            $policy = new Policy();
        }
        
        $policy->title = $title;
        $policy->slug = $slug;
        $policy->content = $content;
        $policy->save();

        return response()->json([
            'success' => true,
            'message' => ""
        ]);
    }

    public function delete(Request $request){
        $policy = Policy::find($request->id);
        $policy->delete();
        return response()->json([
            'success' => true
        ]);
    }

    public function search(Request $request){
        $infoSearch = $request->search;
        $policies = Policy::where('title','LIKE','%'.$infoSearch.'%')->orderBy('title','desc')->paginate(20);

        return view('admin.policy.list',[
            'infoSearch' => $infoSearch,
            'policies' => $policies
        ]);
    }
}
