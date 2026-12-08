<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Enum;

enum ScorePacketEntryType : string{
    use OrdinalEnumTrait;

	case REMOVE = "remove";
	case CHANGE_PLAYER = "changeplayer";
	case CHANGE_ENTITY = "changeentity";
	case CHANGE_FAKE_PLAYER = "changefakeplayer";
}