<?php

namespace App\Http\Controllers;

use App\Services\AliVodService;
use App\Services\SmsService;
use App\Services\TencentVodService;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function __construct(protected SmsService $smsService)
    {
        //
    }
    // 获取地址/上传文件到腾讯云点播
    public function upload(Request $request): \Illuminate\Http\JsonResponse
    {
        // 获取地址
        TencentVodService::getVideo();

        // 上传文件
        $file =$request->file('video');
        $data = TencentVodService::uploadfile($file);
        return response()->json($data);
    }

    // 获取阿里云点播视频播放地址
    public function getVideo(): \Illuminate\Http\JsonResponse
    {
        try {
            $playInfo = AliVodService::getVideoInfo('40c37d2c682a71f0bfd0752281fd0102');
            return response()->json($playInfo);
        } catch (\Exception $e) {
            return $this->error("获取播放地址失败，请联系管理员");
        }
    }

    // 上传视频文件到阿里云点播
    public function uploadVideo(Request $request): \Illuminate\Http\JsonResponse
    {
        $file =$request->file('video');
        // 如何获取$file的路径？本机真实路径，不是虚拟路径
        $video = AliVodService::uploadFile($file);
        return $this->success($video);
    }

    public function sendSms(): \Illuminate\Http\JsonResponse
    {
        $code = rand(1000, 9999);
        $phone = '13721333327';
        $bool = $this->smsService->sendSms($phone, "河南方策管理咨询", "SMS_324395124", json_encode(["code" => $code]));
        if ($bool) {
            return $this->success("发送成功");
        } else {
            return $this->error("发送失败");
        }
    }
}
