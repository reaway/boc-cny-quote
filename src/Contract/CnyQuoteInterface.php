<?php

declare(strict_types=1);

namespace BocCnyQuote\Contract;

interface CnyQuoteInterface
{
    /**
     * 获取所有汇率
     *
     * @return array<string, float>
     */
    public function getQuotes(): array;

    /**
     * 获取指定货币的汇率
     *
     * @param string $currency
     *
     * @return array|null
     */
    public function getQuote(string $currency): array|null;
}