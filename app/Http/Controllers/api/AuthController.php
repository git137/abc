<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\SmsService;
use Exception;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    /**
     * @throws Exception
     */
    public function sendLoginCode(): JsonResponse
    {
        $phone = request('phone');
        if (!preg_match('/^1[3456789]\d{9}$/', $phone)) {
            throw new Exception('手机号不合法');
        }
        $signName = config('services.alibabaCloud.smsSignName');
        $templateCode = config('services.alibabaCloud.smsTemplateCodeYZM');
        $code = rand(1000, 9999);
        $templateParam = json_encode(['code' => $code]);
        cache()->put($phone . 'XCXLoginCode', $code, 10 * 60);
        $smsService = new SmsService();
        $bool = $smsService->sendSms($phone, $signName, $templateCode, $templateParam);
        if ($bool) {
            return $this->success("发送成功");
        } else {
            return $this->error("发送失败");
        }
    }
}
