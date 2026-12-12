<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Enum;

/**
 * Trait for packet-based integer enums.
 * Provides fromPacket/toPacket helpers.
 */
trait PacketIntEnumTrait{

    public static function fromPacket(int $value) : self{
        return self::tryFrom($value) ?? throw new \UnexpectedValueException("Invalid raw value $value for " . static::class);
    }

    public function toPacket() : int{
        return $this->value;
    }
}