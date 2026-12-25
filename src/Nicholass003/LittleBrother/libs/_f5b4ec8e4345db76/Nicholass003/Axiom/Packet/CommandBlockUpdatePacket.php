<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\BlockPosition;

final class CommandBlockUpdatePacket implements Packet{

    public const ID = PacketIds::COMMAND_BLOCK_UPDATE;
    public const RECIPIENT = PacketRecipient::SERVER;

    public bool $isBlock;
    public BlockPosition $blockPosition;
    public int $commandBlockMode;
    public bool $isRedstoneMode;
    public bool $isConditional;
    public int $minecartActorRuntimeId;
    public string $command;
    public string $lastOutput;
    public string $name;
    /** @since v776 */
    public string $filteredName = "";
    public bool $shouldTrackOutput;
    /** @since v361 */
    public int $tickDelay = 0;
    /** @since v361 */
    public bool $executeOnFirstTick = false;
    /** @since v2259 */
    public bool $lastOutputIsRawMessage = false;
}