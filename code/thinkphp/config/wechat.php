<?php
/**
 * 微信支付配置
 *
 * dev_mode 为 true 时启用模拟支付（无需真实商户号），方便开发测试
 * 正式环境请关闭 dev_mode 并配置真实商户信息
 */
return [
    // 开发模式 - true 时使用模拟支付，不依赖真实微信支付商户号
    'dev_mode' => env('WECHAT_DEV_MODE', true),

    // yansongda/pay 微信支付配置
    'wechat' => [
        'default' => [
            // 公众号/小程序 AppID
            'appid' => env('WECHAT_APP_ID', 'wx8888888888888888'),
            // 商户号
            'mchid' => env('WECHAT_MCH_ID', '1230000109'),
            // API v3 密钥
            'mch_secret_key' => env('WECHAT_MCH_SECRET_KEY', ''),
            // 商户证书序列号
            'mch_secret_cert' => env('WECHAT_MCH_SECRET_CERT', ''),
            // 微信支付平台证书路径（微信支付平台公钥）
            'mch_public_cert_path' => env('WECHAT_MCH_PUBLIC_CERT_PATH', ''),
            // 商户私钥路径（apiclient_key.pem）
            'mch_private_key_path' => env('WECHAT_MCH_PRIVATE_KEY_PATH', ''),
            // 通知回调地址
            'notify_url' => env('WECHAT_NOTIFY_URL', ''),
            // 模式: normal-直连商户, service-服务商
            'mode' => env('WECHAT_MODE', 'normal'),
        ],
    ],
];
