<?php

namespace App\Services;

use Exception;
use TencentCloud\Common\Credential;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Profile\HttpProfile;
use TencentCloud\Common\Exception\TencentCloudSDKException;
use TencentCloud\Vod\V20180717\VodClient;
use TencentCloud\Vod\V20180717\Models\PullUploadRequest;
use Vod\VodUploadClient;
use Vod\Model\VodUploadRequest;

// 腾讯云Vod
class TencentVodService
{
    // 上传文件到Vod
    public static function uploadfile($file)
    {
        $fileName = time() . $file->getClientOriginalName();
        $uploadPath = public_path() . '/uploads/';
        //先把file上传到本地
        $file->move($uploadPath, $fileName);

        $client = new VodUploadClient(env("TENCENT_SECRET_ID"), env("TENCENT_SECRET_KEY"));
        $req = new VodUploadRequest();
        $req->MediaFilePath = $uploadPath . $fileName;
        return $client->upload("ap-guangzhou", $req);
    }

    /**
     * 通过URL上传
     * @throws Exception
     */
    public function uploadByUrl($url)
    {
        try {
            // 实例化一个认证对象，入参需要传入腾讯云账户 SecretId 和 SecretKey，此处还需注意密钥对的保密
            // 代码泄露可能会导致 SecretId 和 SecretKey 泄露，并威胁账号下所有资源的安全性
            // 以下代码示例仅供参考，建议采用更安全的方式来使用密钥
            // 请参见：https://cloud.tencent.com/document/product/1278/85305
            // 密钥可前往官网控制台 https://console.cloud.tencent.com/cam/capi 进行获取
            $cred = new Credential(env("TENCENT_SECRET_ID"), getenv("TENCENT_SECRET_KEY"));
            // 使用临时密钥示例
            // $cred = new Credential("SecretId", "SecretKey", "Token");
            // 实例化一个http选项，可选的，没有特殊需求可以跳过
            $httpProfile = new HttpProfile();
            $httpProfile->setEndpoint("vod.tencentcloudapi.com");

            // 实例化一个client选项，可选的，没有特殊需求可以跳过
            $clientProfile = new ClientProfile();
            $clientProfile->setHttpProfile($httpProfile);
            // 实例化要请求产品的client对象,clientProfile是可选的
            $client = new VodClient($cred, "ap-guangzhou", $clientProfile);

            // 实例化一个请求对象,每个接口都会对应一个request对象
            $req = new PullUploadRequest();

            $params = array(
                "MediaUrl" => "https://cdnvideo.zhongbiao001.com/%E6%8A%96%E9%9F%B32025719-613350.mp4"
            );
            $req->fromJsonString(json_encode($params));

            // 返回的resp是一个PullUploadResponse的实例，与请求对象对应
            $resp = $client->PullUpload($req);

            // 输出json格式的字符串回包
            print_r($resp->toJsonString());
        }
        catch(TencentCloudSDKException $e) {
            echo $e;
        }
    }


    public static function getVideo() {
        $key = env("ANTI_THEFT_KEY");
        $originalUrl = "http://1257422059.vod2.myqcloud.com/d0bcdc67vodcq1257422059/83a189e05145403692322474194/igaTdvmEHTAA.mp4";
        $originalString = parse_url($originalUrl, PHP_URL_PATH);
        $lastSlashPos = strrpos($originalString, '/');
        $dir = substr($originalString, 0, $lastSlashPos + 1);
        $t = dechex(time() + 3600); // 过期时间（1小时后）
        $exper = 0; // 试看时间  s
        $rlimit = 0;
        $us = bin2hex(random_bytes(5)); // 随机字符串
        // $signStr = $key . $dir . $t . $exper  . $us;
        $sign = md5($key . $dir . $t . $exper . $rlimit . $us);
        // 必须按t→exper→rlimit→us→sign顺序排列
        $playUrl = $originalUrl . "?t=" . $t  . "&exper=" . $exper  . "&rlimit=" . $rlimit . "&us=" . $us . "&sign=" . $sign;
        var_dump($playUrl);die;
    }

}
