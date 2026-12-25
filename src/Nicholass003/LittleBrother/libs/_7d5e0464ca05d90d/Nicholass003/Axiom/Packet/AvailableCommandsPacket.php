<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Command\ChainedSubCommandRawData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Command\CommandEnumConstraintRawData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Command\CommandEnumRawData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Command\CommandRawData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Command\CommandSoftEnum;

class AvailableCommandsPacket implements Packet{

    public const ID = PacketIds::AVAILABLE_COMMANDS;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @var list<string> */
    public array $enumValues = [];
    /**
     * @since v594
     * @var list<string>
     */
    public array $chainedSubCommandValues = [];
    /** @var list<string> */
    public array $postfixes = [];
    /** @var list<CommandEnumRawData> */
    public array $enums = [];
    /**
     * @since v594
     * @var list<ChainedSubCommandRawData>
     */
    public array $chainedSubCommandData = [];
    /** @var list<CommandRawData> */
    public array $commandData = [];
    /**
     * @since v282
     * @var list<CommandSoftEnum>
     */
    public array $softEnums = [];
    /**
     * @since v388
     * @var list<CommandEnumConstraintRawData>
     */
    public array $enumConstraints = [];
}