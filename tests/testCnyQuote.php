<?php

use BocCnyQuote\CnyQuote;

require dirname(__DIR__) . '/vendor/autoload.php';

$config = [
    'default' => 'desktop', // 默认驱动
    'sources' => [
        'juhe' => [
            'key' => '666666', // API访问密钥
        ],
    ],
];

$cnyQuote = new CnyQuote($config);
dump($cnyQuote->getQuotes());
//dump($cnyQuote->source('juhe')->getQuotes());
//dump($cnyQuote->source('mobile')->getQuotes());
//dump($cnyQuote->source('we_chat_mini_program')->getQuotes());
dump($cnyQuote);