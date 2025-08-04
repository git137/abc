<?php

namespace App\Http\Controllers;

use App\Services\AliVodService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use App\Services\TencentVodService;
use Illuminate\Support\Facades\Log;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;


    /**
     * 成功返回
     *
     * @param [type] $data
     * @param string $message
     * @return JsonResponse
     */
    public function success($data = null, string $message = '成功'): JsonResponse
    {
        $m = [
            'code' => 200,
            'success' => true,
            'message' => $message,
            'data' => $data
        ];
        return response()->json($m, 200, [] ,JSON_UNESCAPED_UNICODE);
    }

    public function successPage($total, $data): JsonResponse
    {
        $m = [
            'code' => 200,
            'success' => true,
            'message' => '成功',
            'data' => [
                'result' => $data,
                'total' => $total
            ]
        ];
        return response()->json($m, 200, [] ,JSON_UNESCAPED_UNICODE);
    }

    public function error(string $message = 'error', $data = null, int $code = 400): JsonResponse
    {
        $m = $data === null ? [
            'code' => $code,
            'success' => false,
            'message' => $message
        ] : [
            'code' => $code,
            'success' => false,
            'message' => $message,
            'data' => $data
        ];
        Log::error($message);
        return response()->json($m, 200, [] ,JSON_UNESCAPED_UNICODE);
    }

}
