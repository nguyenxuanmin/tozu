<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Project;
use App\Services\AdminService;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->adminService = new AdminService;
    }

    public function show(){
        $infoSearch = "";
        $projects = Project::orderBy('title','asc')->paginate(20);
        return view('admin.project.list',[
            'infoSearch' => $infoSearch,
            'projects' => $projects
        ]);
    }

    public function add(){
        $titlePage = "Thêm dự án";
        $action = "add";
        return view('admin.project.main',[
            'titlePage' => $titlePage,
            'action' => $action
        ]);
    }

    public function edit($id){
        $titlePage = "Sửa dự án";
        $action = "edit";
        $project = Project::find($id);
        return view('admin.project.main',[
            'titlePage' => $titlePage,
            'action' => $action,
            'project' => $project
        ]);
    }

    public function save(Request $request){
        $title = trim($request->title);
        $slug = Str::slug($title);
        $description = $request->description;
        $content = $request->content;
        if (isset($_FILES["image"])) {
            $image = $_FILES["image"]["name"];
        }else{
            $image = "";
        }
        $action = $request->action;

        if (empty($title)) {
            return response()->json([
                'success' => false,
                'message' => 'Tiêu đề không được để trống.'
            ]);
        }

        if($action == "edit"){
            $projectTitleExist = Project::where('slug',$slug)->where('id','<>',$request->id)->first();
        }else{
            $projectTitleExist = Project::where('slug',$slug)->first();
        }

        if (isset($projectTitleExist)) {
            return response()->json([
                'success' => false,
                'message' => 'Tiêu đề dự án đã tồn tại.'
            ]);
        }

        if($action == "edit"){
            $project = Project::find($request->id);
        }else{
            $project = new Project();
        }

        if (!empty($image)) {
            if($action == "edit"){
                if (app()->environment('local')) {
                    $imagePath = public_path('storage/projects/' . $project->image);
                } else {
                    $imagePath = rtrim(env('SHARED_UPLOAD_PATH'), '/') . '/projects/' . $project->image;
                }
                if (file_exists($imagePath) && is_file($imagePath)) {
                    unlink($imagePath);
                }
            }
            $messageError = $this->adminService->generateImage($_FILES["image"],'projects');
            if($messageError != ""){
                return response()->json([
                    'success' => false,
                    'message' => $messageError
                ]);
            }
        }else{
            $image = $project->image;
        }
        
        $project->title = $title;
        $project->slug = $slug;
        $project->description = $description;
        $project->content = $content;
        $project->image = $image;
        $project->save();

        return response()->json([
            'success' => true,
            'message' => ""
        ]);
    }

    public function delete(Request $request){
        $project = Project::find($request->id);
        if (app()->environment('local')) {
            $imagePath = public_path('storage/projects/' . $project->image);
        } else {
            $imagePath = rtrim(env('SHARED_UPLOAD_PATH'), '/') . '/projects/' . $project->image;
        }
        if (file_exists($imagePath) && is_file($imagePath)) {
            unlink($imagePath);
        }
        $project->delete();
        return response()->json([
            'success' => true
        ]);
    }

    public function search(Request $request){
        $infoSearch = $request->search;
        $projects = Project::where('title','LIKE','%'.$infoSearch.'%')->orderBy('title','desc')->paginate(20);

        return view('admin.project.list',[
            'infoSearch' => $infoSearch,
            'projects' => $projects
        ]);
    }
}
