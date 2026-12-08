<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\GameRule;

class GameRulesChangedPacket implements Packet{

    public const ID = PacketIds::GAME_RULES_CHANGED;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @var array<string, GameRule> */
    public array $gameRules = [];
}