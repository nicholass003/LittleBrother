<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum ShowStoreOfferRedirectType : int{
    use PacketIntEnumTrait;

    case MARKETPLACE = 0;
    case DRESSING_ROOM = 1;
    case THIRD_PARTY_SERVER_PAGE = 2;
}