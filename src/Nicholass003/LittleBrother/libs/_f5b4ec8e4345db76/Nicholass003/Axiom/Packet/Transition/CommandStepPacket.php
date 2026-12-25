<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;

/** @since v91 */
class CommandStepPacket implements Packet{

    public const ID = PacketIds::COMMAND_STEP;
    public const RECIPIENT = PacketRecipient::SERVER;

    public string $command;
    public string $overload;
    public int $unknown1;
    public int $currentStep;
    public bool $done;
    public int $clientId;
    public string $inputJson;
    public string $outputJson;
    public int $unknown2 = 0;
    public int $unknown3 = 0;
    public int $actorUniqueId = 0;
}