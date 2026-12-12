<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data;

enum PacketRecipient : int{

    case CLIENT = 0;
    case SERVER = 1;
    case BOTH = 2;
}