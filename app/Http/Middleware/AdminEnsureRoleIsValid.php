<?php

namespace App\Http\Middleware;

use App\Models\AdminUser;
use Closure;
use Exception;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Symfony\Component\HttpFoundation\Response;

class AdminEnsureRoleIsValid
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function handle($request, Closure $next): Response
    {
        $token = $request->header('X-Access-Token');
        if (empty($token)) {
            return response()->json([
                'code' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }
        try {
            $adminUserId = cache()->get('admin-user-' . $token);
            $adminUser = AdminUser::query()->find($adminUserId);
            if (empty($adminUser)) {
                return response()->json([
                    'code' => 401,
                    'message' => 'Unauthorized',
                ], 401);
            }
            $request->setUserResolver(function () use ($adminUser) {
                return $adminUser;
            });
            return $next($request);
        } catch (Exception $e) {
            return response()->json([
                'code' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }
    }
}
