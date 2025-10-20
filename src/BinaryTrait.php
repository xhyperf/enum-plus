<?php

declare(strict_types=1);

namespace XHyperf\EnumPlus;

use IntBackedEnum;

/**
 * 二进制值类型枚举特性
 * @mixin IntBackedEnum
 */
trait BinaryTrait
{
    /**
     * 判断二进制值是否包含当前枚举值
     * @param int|self $value
     * @return bool
     */
    public function in(int|self $value): bool
    {
        return (($value instanceof self ? $value->value : $value) & $this->value) === $this->value;
    }
}