<?php

namespace App\Http\Controllers;

use App\Services\AliVodService;
use App\Services\OssService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function ossUpload(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|max:10240', // 最大10MB
        ]);
        $file =$request->file('file');
        $ossService = new OssService();
        try {
            $url = $ossService->upload($file);
            return $this->success($url);
        } catch (\Exception $e) {
            return $this->error("上传失败");
        }
    }

    public function uploadVideo(Request $request): JsonResponse
    {
        $file =$request->file('video');
        $video = AliVodService::uploadFile($file);
        return $this->success($video);
    }
}
