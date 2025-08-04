<?php

namespace App\Services;

use AlibabaCloud\SDK\Dysmsapi\V20170525\Dysmsapi;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendSmsRequest;
use AlibabaCloud\Tea\Utils\Utils;
use Darabonba\OpenApi\Models\Config;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public function sendSms($phone, $signName, $templateCode, $templateParam) {
        $config = new Config([
            "accessKeyId" => config('services.alibabaCloud.accessKeyId'),
            "accessKeySecret" =>  config('services.alibabaCloud.accessKeySecret'),
            "endpoint" => "dysmsapi.aliyuncs.com",
        ]);
        $client = new Dysmsapi($config);
        $sendReq = new SendSmsRequest([
            "phoneNumbers" => $phone,
            "signName" => $signName,
            "templateCode" => $templateCode,
            "templateParam" => $templateParam
        ]);
        $sendResp = $client->sendSms($sendReq);
        log::info('发送短信结果', ['sendResp' => $sendResp]);
        $code = $sendResp->body->code;
        if (!Utils::equalString($code, "OK")) {
            log::info("错误信息: " . $sendResp->body->message);
            return false;
        }
        return true;
    }
}
