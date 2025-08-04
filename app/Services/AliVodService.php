<?php

namespace App\Services;

use AlibabaCloud\SDK\Vod\V20170321\Models\CreateUploadVideoRequest;
use AlibabaCloud\SDK\Vod\V20170321\Vod;
use Exception;
use AlibabaCloud\Tea\Exception\TeaError;
use Darabonba\OpenApi\Models\Config;
use AlibabaCloud\SDK\Vod\V20170321\Models\GetPlayInfoRequest;
use Illuminate\Support\Facades\Log;
use OSS\OssClient;

class AliVodService
{
    public static function Initialization(): Vod
    {
        $config = new Config([]);
        // 您的AccessKey ID
        $config->accessKeyId = config('services.alibabaCloud.accessKeyId');
        // 您的AccessKey Secret
        $config->accessKeySecret = config('services.alibabaCloud.accessKeySecret');
        // 您的可用区ID
        $config->regionId = "cn-beijing";
        return new Vod($config);
    }

    public static function GetPlayInfoSample($client, $videoId){
        $request = new GetPlayInfoRequest([]);
        // 视频ID。
        $request->videoId = $videoId;
        return $client->getPlayInfo($request);
    }

    /**
     * 获取视频播放地址
     * @throws Exception
     */
    public static function getVideoInfo($videoId){
        try {
            $client = self::Initialization();
            $info = self::GetPlayInfoSample($client, $videoId);
            return $info->body;
        } catch (Exception $error) {
            if (!($error instanceof TeaError)) {
                $error = new TeaError([], $error->getMessage(), $error->getCode(), $error);
            }
            Log::error('获取视频播放地址失败', ['error' => $error]);
            throw new Exception('获取播放地址失败，请联系管理员');
        }
    }

    // 上传视频文件到阿里云点播
    public static function uploadFile($file): string
    {
        $client = self::Initialization();
        $createUploadVideoRequest = new CreateUploadVideoRequest([
            "title" => $file->getClientOriginalName(),
            "fileName" => $file->getClientOriginalName()
        ]);
        $createUploadVideoResponse = $client->createUploadVideo($createUploadVideoRequest);
        $videoId = $createUploadVideoResponse->body->videoId;
//        var_dump($videoId);
        $uploadAddress = json_decode(base64_decode($createUploadVideoResponse->body->uploadAddress), true);
        $uploadAuth = json_decode(base64_decode($createUploadVideoResponse->body->uploadAuth), true);
//        var_dump($uploadAddress);
//        var_dump($uploadAuth);
//        // 使用UploadAuth和UploadAddress初始化OSS客户端
        $ossClient = self::init_oss_client($uploadAuth, $uploadAddress);
        self::multipart_upload_file($ossClient, $uploadAddress, $file);
        // 获取详情
//        return self::getVideoInfo($videoId);
        return $videoId;
    }

    private static function init_oss_client(mixed $uploadAuth, mixed $uploadAddress)
    {
        $ossClient = new OssClient($uploadAuth['AccessKeyId'], $uploadAuth['AccessKeySecret'], $uploadAddress['Endpoint'],
            false, $uploadAuth['SecurityToken']);
        $ossClient->setTimeout(86400*7);    // 设置请求超时时间，单位秒，默认是5184000秒, 建议不要设置太小，如果上传文件很大，消耗的时间会比较长
        $ossClient->setConnectTimeout(10);  // 设置连接超时时间，单位秒，默认是10秒
        return $ossClient;
    }

    public static function upload_local_file($ossClient, $uploadAddress, $localFile) {
        return $ossClient->uploadFile($uploadAddress['Bucket'], $uploadAddress['FileName'], $localFile);
    }

    // 大文件分片上传，支持断点续传；最大支持48.8TB
    public static function multipart_upload_file($ossClient, $uploadAddress, $localFile) {
        return $ossClient->multiuploadFile($uploadAddress['Bucket'], $uploadAddress['FileName'], $localFile);
    }
}
