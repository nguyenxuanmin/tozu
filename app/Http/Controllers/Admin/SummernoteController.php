<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AdminService;

class SummernoteController extends Controller
{
    public function __construct()
    {
        $this->adminService = new AdminService;
    
    }

    public function upload(Request $request){
        if(isset($_FILES["file"])) {
            $file = $_FILES["file"];
            $messageError = $this->adminService->generateImage($file,'summernotes');
            if($messageError != ""){
                return response()->json([
                    'success' => false,
                    'message' => $messageError
                ]);
            }else{
                if (app()->environment('local')) {
                    $imagePath = public_path('storage/summernotes/' . $file["name"]);
                } else {
                    $imagePath = rtrim(env('SHARED_UPLOAD_PATH'), '/') . '/summernotes/' . $file["name"];
                }
                return response()->json([
                    'success' => true,
                    'url' => $imagePath
                ]);
            }
        }
    }
}
