<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum AttributeEnvironmentPayloadType : int{
    use PacketIntEnumTrait;

    case CONSTANT = 0;
    case TRANSITION = 1;
    case NOISE_TRANSITION = 2;
}