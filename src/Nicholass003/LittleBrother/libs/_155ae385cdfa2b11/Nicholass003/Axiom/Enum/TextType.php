<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum TextType : int{
    use PacketIntEnumTrait;

    case RAW = 0;
    case CHAT = 1;
    case TRANSLATION = 2;
    case POPUP = 3;
    case JUKEBOX_POPUP = 4;
    case TIP = 5;
    case SYSTEM = 6;
    case WHISPER = 7;
    case ANNOUNCEMENT = 8;
    /** @since v407 */
    case JSON_WHISPER = 9;
    /** @since v332 */
    case JSON = 10;
    case JSON_ANNOUNCEMENT = 11;
}