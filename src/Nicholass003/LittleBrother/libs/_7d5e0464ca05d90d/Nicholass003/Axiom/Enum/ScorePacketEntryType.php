<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum ScorePacketEntryType : string{
    use OrdinalEnumTrait;

    case REMOVE = "remove";
    case CHANGE_PLAYER = "changeplayer";
    case CHANGE_ENTITY = "changeentity";
    case CHANGE_FAKE_PLAYER = "changefakeplayer";
}