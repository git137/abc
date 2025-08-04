<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\UserModel;
use App\Services\JwtService;
use App\Services\SmsService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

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

    /**
     * @throws Exception
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function login(): JsonResponse
    {
        $phone = request('phone');
        $code = request('code');
        if (!preg_match('/^1[3456789]\d{9}$/', $phone)) {
            throw new Exception('手机号不合法');
        }
        if (empty($code)) {
            throw new Exception('请输入验证码');
        }
        try {
            $cacheCode = cache()->get($phone . 'XCXLoginCode');
            if (!$cacheCode) {
                throw new Exception('验证码已过期，请重新获取');
            }
            if ($cacheCode != $code) {
                throw new Exception('验证码错误');
            }
            UserModel::query()->where('phone', $phone)->firstOrCreate([
                'phone' => $phone
            ]);
            $jwtService = new JwtService();
            $token = $jwtService->sign($phone);
            cache()->put('XCX-TOKEN-' . $token, $token, $jwtService->expireTime / 1000);
            return $this->success([
                'token' => $token
            ]);
        } catch (Exception $e) {
            Log::info("login-error", [$e->getMessage()]);
            throw new Exception('登录失败');
        }
    }
}
