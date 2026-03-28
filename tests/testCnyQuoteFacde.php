<?php

use BocCnyQuote\Facade\CnyQuoteFacade;
use Think\Component\Config\Facade\ConfigFacade;

require dirname(__DIR__) . '/vendor/autoload.php';

$config = [
    'default' => 'desktop', // 默认驱动
    'sources' => [
        'juhe' => [
            'key' => '888888', // API访问密钥
        ],
    ],
];
ConfigFacade::set($config, 'boc_cny_quote');

// dump(CnyQuoteFacade::getQuotes());
// dump(CnyQuoteFacade::source('juhe')->getQuotes());
// dump(CnyQuoteFacade::source('mobile')->getQuotes());
dump(CnyQuoteFacade::source('we_chat_mini_program')->getQuotes());