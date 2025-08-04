<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Services\SmsService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class AdminAuthController extends Controller
{
    /**
     * 发送短信验证码
     * @throws Exception
     */
    public function sendSms(): JsonResponse
    {
        $phone = request('phone');
        if (!preg_match('/^1[3456789]\d{9}$/', $phone)) {
            throw new Exception('手机号不合法');
        }
        $signName = config('services.alibabaCloud.smsSignName');
        $templateCode = config('services.alibabaCloud.smsTemplateCodeYZM');
        $code = rand(1000, 9999);
        $templateParam = json_encode(['code' => $code]);
        cache()->put($phone . 'AdminLoginCode', $code, 10 * 60);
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
        Log::info('admin-login', request()->all());
        $phone = request('phone');
        $code = request('code');
        if (!preg_match('/^1[3456789]\d{9}$/', $phone)) {
            throw new Exception('手机号不合法');
        }
        if (empty($phone) || empty($code)) {
            throw new Exception('请输入手机号或验证码');
        }
        $adminUser = AdminUser::query()->where('phone', $phone)->first();
        if (!$adminUser) {
            throw new Exception('用户不存在');
        }
        try {
            $cacheCode = cache()->get($phone . 'AdminLoginCode');
            if (!$cacheCode) {
                throw new Exception('验证码已过期，请重新获取');
            }
            if ($cacheCode != $code) {
                throw new Exception('验证码错误');
            }
            $token = sha1($adminUser->id . time() . rand(100000, 999999));
            cache()->put('admin-user-' . $token, $adminUser->id, 3600 * 24);
            return $this->success([
                'token' => $token,
                'adminUser' => $adminUser
            ]);
        } catch (Exception $e) {
            Log::info("login-error", [$e->getMessage()]);
            throw new Exception('登录失败');
        }
    }
}
