<?php

namespace App\Services;

class JwtService
{
    public int|float $expireTime = 60 * 60 * 1000 * 24 * 15;
    public string $adminKey = 'Admin@XJC';
    public string $xcxKey = 'Xcx@XJC';


}
