<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum AttributeEnvironmentPayloadType : int{
    use PacketIntEnumTrait;

    case CONSTANT = 0;
    case TRANSITION = 1;
    case NOISE_TRANSITION = 2;
}