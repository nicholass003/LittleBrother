<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum ShowStoreOfferRedirectType : int{
    use PacketIntEnumTrait;

    case MARKETPLACE = 0;
    case DRESSING_ROOM = 1;
    case THIRD_PARTY_SERVER_PAGE = 2;
}