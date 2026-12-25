<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;

/** @since v105 */
class CommandBlockUpdatePacket implements Packet{

    public const ID = PacketIds::COMMAND_BLOCK_UPDATE;
    public const RECIPIENT = PacketRecipient::SERVER;

    public bool $isBlock;
    public ?BlockPosition $blockPosition = null;
    public int $commandBlockMode = 0;
    public bool $isRedstoneMode = false;
    public bool $isConditional = false;
    public int $minecartActorRuntimeId = 0;
    public string $command = '';
    public string $lastOutput = '';
    public string $name = '';
    public bool $shouldTrackOutput = false;
}