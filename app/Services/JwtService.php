<?php

namespace App\Services;

use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Log;

class JwtService
{
    public int|float $expireTime = 60 * 60 * 1000 * 24 * 15;
    public string $xcxKey = 'XCX@XJC';

    public function sign($phone): string
    {
        $expireTime = $this->expireTime + time();
        $payload = [
            "phone" => $phone,
            "expireTime" => $expireTime,
        ];
        return Jwt::encode($payload, $this->xcxKey, 'HS256');
    }

    public function verify($token, $phone): bool
    {
        try {
            $decoded = JWT::decode($token, new Key($this->xcxKey, 'HS256'));
            if ($decoded->phone == $phone) {
                return true;
            }
        } catch (Exception $e) {
            Log::error($e->getMessage());
        }
        return false;
    }

}
