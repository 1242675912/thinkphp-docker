<?php
// [ ThinkPHP 8.0 入口文件 ]

// 定义应用目录
define('app_path', __DIR__ . '/../app/');

// 加载基础文件
// 加载 Composer 自动加载
require __DIR__ . '/../vendor/autoload.php';

// 执行应用
$http = (new \think\App())->http;

$response = $http->run();

$response->send();

$http->end($response);
