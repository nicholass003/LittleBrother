<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Command\CommandOriginData;

class CommandRequestPacket implements Packet{

    public const ID = PacketIds::COMMAND_REQUEST;
    public const RECIPIENT = PacketRecipient::SERVER;

    public string $command;
    public CommandOriginData $originData;
    public bool $isInternal;
    /**
     * @since v567
     * @since v898 string $version
     */
    public int|string $version;
}