<?php
declare (strict_types = 1);

namespace app\middleware;

use Closure;
use think\App;
use think\Config;
use think\Request;
use think\Response;

class TraceDebug
{
    protected $config = [];
    protected $app;

    public function __construct(App $app, Config $config)
    {
        $this->app    = $app;
        $this->config = $config->get('trace');
    }

    public function handle($request, Closure $next)
    {
        $response = $next($request);

        if ($this->app->isDebug() && $request->isAjax()) {
            $this->app->debug(false);
        }

        return $response;
    }
}
