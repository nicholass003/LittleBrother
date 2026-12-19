<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_620a22daa35f84ce\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_620a22daa35f84ce\Nicholass003\Axiom\Data\PacketRecipient;

interface Packet{

    public const ID = 0;

    public const RECIPIENT = PacketRecipient::BOTH;
}