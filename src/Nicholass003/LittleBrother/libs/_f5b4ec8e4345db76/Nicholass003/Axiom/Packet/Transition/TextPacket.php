<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class TextPacket implements Packet{

    public const ID = PacketIds::TEXT;
    public const RECIPIENT = PacketRecipient::BOTH;

    public const TYPE_RAW = 0;
    public const TYPE_CHAT = 1;
    public const TYPE_TRANSLATION = 2;
    public const TYPE_POPUP = 3;
    public const TYPE_TIP = 4;
    public const TYPE_SYSTEM = 5;
    /** @since v91 */
    public const TYPE_WHISPER = 6;
    /** @since v113 */
    public const TYPE_ANNOUNCEMENT = 7;

    public int $type;
    public string $sourceName = '';
    public string $message = '';
    /** @var list<string> */
    public array $parameters = [];
}