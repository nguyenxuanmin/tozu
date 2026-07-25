<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Article;
use App\Services\AdminService;

class ArticleController extends Controller
{
    public function __construct()
    {
        $this->adminService = new AdminService;
    }

    public function show(){
        $infoSearch = "";
        $articles = Article::orderBy('title','asc')->paginate(20);
        return view('admin.article.list',[
            'infoSearch' => $infoSearch,
            'articles' => $articles
        ]);
    }

    public function add(){
        $titlePage = "Thêm tin tức";
        $action = "add";
        return view('admin.article.main',[
            'titlePage' => $titlePage,
            'action' => $action
        ]);
    }

    public function edit($id){
        $titlePage = "Sửa tin tức";
        $action = "edit";
        $article = Article::find($id);
        return view('admin.article.main',[
            'titlePage' => $titlePage,
            'action' => $action,
            'article' => $article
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
            $articleTitleExist = Article::where('slug',$slug)->where('id','<>',$request->id)->first();
        }else{
            $articleTitleExist = Article::where('slug',$slug)->first();
        }

        if (isset($articleTitleExist)) {
            return response()->json([
                'success' => false,
                'message' => 'Tiêu đề tin tức đã tồn tại.'
            ]);
        }

        if($action == "edit"){
            $article = Article::find($request->id);
        }else{
            $article = new Article();
        }

        if (!empty($image)) {
            if($action == "edit"){
                if (app()->environment('local')) {
                    $imagePath = public_path('storage/articles/' . $article->image);
                } else {
                    $imagePath = rtrim(env('SHARED_UPLOAD_PATH'), '/') . '/articles/' . $article->image;
                }
                if (file_exists($imagePath) && is_file($imagePath)) {
                    unlink($imagePath);
                }
            }
            $messageError = $this->adminService->generateImage($_FILES["image"],'articles');
            if($messageError != ""){
                return response()->json([
                    'success' => false,
                    'message' => $messageError
                ]);
            }
        }else{
            $image = $article->image;
        }
        
        $article->title = $title;
        $article->slug = $slug;
        $article->description = $description;
        $article->content = $content;
        $article->image = $image;
        $article->save();

        return response()->json([
            'success' => true,
            'message' => ""
        ]);
    }

    public function delete(Request $request){
        $article = article::find($request->id);
        if (app()->environment('local')) {
            $imagePath = public_path('storage/articles/' . $article->image);
        } else {
            $imagePath = rtrim(env('SHARED_UPLOAD_PATH'), '/') . '/articles/' . $article->image;
        }
        if (file_exists($imagePath) && is_file($imagePath)) {
            unlink($imagePath);
        }
        $article->delete();
        return response()->json([
            'success' => true
        ]);
    }

    public function search(Request $request){
        $infoSearch = $request->search;
        $articles = Article::where('title','LIKE','%'.$infoSearch.'%')->orderBy('title','desc')->paginate(20);

        return view('admin.article.list',[
            'infoSearch' => $infoSearch,
            'articles' => $articles
        ]);
    }
}
