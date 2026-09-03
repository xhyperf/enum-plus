<?php

declare(strict_types=1);

namespace XHyperf\EnumPlus;

use BackedEnum;

/**
 * @mixin BackedEnum
 */
trait ValTrait
{
    /**
     * 获取格式化后的键
     * @param int|string ...$args
     * @return string
     */
    public function val(int|string ...$args): string
    {
        if (! $args) {
            return $this->value;
        }

        $count     = substr_count($this->value, '%');
        $take      = array_splice($args, 0, $count);
        $separator = match (true) {
            str_contains($this->value, ':') => ':',
            default => '.'
        };

        $args = array_filter($args);

        return sprintf($this->value, ...$take) .
               ($args ? $separator . implode($separator, $args) : '');
    }

    /**
     * 判断值是否和当前枚举相等
     * @param int|string|BackedEnum $value
     * @return bool
     */
    public function eq(int|string|BackedEnum|null $value): bool
    {
        return $this->value === ($value instanceof BackedEnum ? $value->value : $value);
    }

    /**
     * 判断值是否和当前枚举不相等
     * @param int|string|BackedEnum $value
     * @return bool
     */
    public function neq(int|string|BackedEnum|null $value): bool
    {
        return $this->value !== ($value instanceof BackedEnum ? $value->value : $value);
    }
}
