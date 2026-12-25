<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum AttributeEnvironmentPayloadType : int{
    use PacketIntEnumTrait;

    case CONSTANT = 0;
    case TRANSITION = 1;
    case NOISE_TRANSITION = 2;
}