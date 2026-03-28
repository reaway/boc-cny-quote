<?php

declare(strict_types=1);

namespace BocCnyQuote\Source;

use Exception;
use BocCnyQuote\Abstract\CnyQuoteAbstract;

class Juhe extends CnyQuoteAbstract
{
    /**
     * 数据来源URL
     */
    protected string $sourceUrl = 'http://web.juhe.cn/finance/exchange/rmbquot';

    /**
     * 配置项
     */
    protected array $config = [
        'key' => '',
    ];

    /**
     * 获取汇率数据
     *
     * @return string 汇率数据
     * @throws Exception
     */
    public function fetchContent(): string
    {
        $params = [
            'key' => $this->config['key'], // API访问密钥
            'type' => '0' // 两种格式(0或者1,默认为0)
        ];
        $result = $this->httpClient->post($this->sourceUrl, $params);
        return $result['body'];
    }

    /**
     * 解析汇率数据
     *
     * @return array 解析后的数据
     * @throws Exception
     */
    public function parseData(): array
    {
        $body = $this->getResponse();
        if (empty($body)) {
            throw new Exception('返回数据空');
        }
        $data = json_decode($body, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('返回数据格式错误');
        }
        if ($data['error_code'] != 0) {
            throw new Exception($data['reason']);
        }
        return $data['result'][0] ?? [];
    }

    /**
     * 格式化数据
     *
     * @param array $data 解析后的数据
     *
     * @return array 格式化后的数据
     * @throws Exception
     */
    public function formatData(array $data): array
    {
        $quotes = [];
        foreach ($data as $row) {
            $code = $this->findCurrencyCode($row['name']);
            if (empty($code)) {
                continue;
            }
            $quotes[$code] = [
                'name' => $row['name'],
                'code' => $code,
                'exchange_buy' => $this->convertAmount($row['fBuyPri']),
                'exchange_sell' => $this->convertAmount($row['fSellPri']),
                'cash_buy' => $this->convertAmount($row['mBuyPri']),
                'cash_sell' => $this->convertAmount($row['mSellPri']),
                'bank_conversion' => $this->convertAmount($row['bankConversionPri']),
                'publish_time' => $row['date'] . ' ' . $row['time']
            ];
        }
        return $quotes;
    }
}