<?php
declare (strict_types = 1);

namespace app\middleware;

use Closure;

class CorsMiddleware
{
    public function handle($request, Closure $next)
    {
        // 允许所有来源的跨域请求
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        header('Access-Control-Max-Age: 86400');

        // 预检请求直接返回 204
        if ($request->method() === 'OPTIONS') {
            return response('', 204);
        }

        return $next($request);
    }
}
