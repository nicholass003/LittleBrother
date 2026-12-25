<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

use InvalidArgumentException;

trait OrdinalEnumTrait{

    public static function fromOrdinal(int $ordinal) : self{
        return self::cases()[$ordinal] ?? throw new InvalidArgumentException("Invalid ordinal value $ordinal for " . static::class);
    }

    public function toOrdinal() : int{
        /** @var array<string, int> $ordinals */
        static $ordinals = [];

        if($ordinals === []){
            foreach(self::cases() as $ordinal => $case){
                $ordinals[$case->name] = $ordinal;
            }
        }

        return $ordinals[$this->name];
    }

    public static function fromPacket(int|string $value) : self{
        return self::tryFrom($value) ?? throw new InvalidArgumentException("Invalid value $value for " . static::class);
    }

    public function toPacket() : int|string{
        return $this->value;
    }
}