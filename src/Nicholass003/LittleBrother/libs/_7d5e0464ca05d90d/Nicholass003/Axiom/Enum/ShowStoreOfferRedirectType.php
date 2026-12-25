<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum ShowStoreOfferRedirectType : int{
    use PacketIntEnumTrait;

    case MARKETPLACE = 0;
    case DRESSING_ROOM = 1;
    case THIRD_PARTY_SERVER_PAGE = 2;
}