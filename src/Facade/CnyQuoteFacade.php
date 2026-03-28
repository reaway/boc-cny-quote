<?php

declare(strict_types=1);

namespace BocCnyQuote\Facade;

use Think\Component\Facade\Facade;
use BocCnyQuote\CnyQuote;
use BocCnyQuote\Abstract\CnyQuoteAbstract;

/**
 * CnyQuoteFacade 门面
 * @package BocCnyQuote\Facade
 * @mixin CnyQuote
 * @method static CnyQuoteAbstract source(string|null $name) 获取指定驱动实例
 * @method static string getResponse() 获取响应内容
 * @method static string getSourceUrl() 获取数据来源URL
 * @method array fetchData() 获取数据源响应内容
 * @method static array getQuotes() 获取所有人民币汇率数据
 * @method static array|null getQuote(string $currency) 获取指定货币的人民币汇率
 */
class CnyQuoteFacade extends Facade
{
    /**
     * 获取当前Facade对应类名（或者已经绑定的容器对象标识）
     * @access protected
     * @return string
     */
    protected static function getFacadeClass(): string
    {
        return CnyQuote::class;
    }
}