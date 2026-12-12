<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Enum;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\MoveActorDeltaPacket;

enum MoveActorDeltaFlag : int{

    case HAS_X = 0x01;
    case HAS_Y = 0x02;
    case HAS_Z = 0x04;
    case HAS_PITCH = 0x08;
    case HAS_YAW = 0x10;
    case HAS_HEAD_YAW = 0x20;
    case GROUND = 0x40;
    case TELEPORT = 0x80;
    case FORCE_MOVE_LOCAL_ENTITY = 0x100;

    /**
     * Builds the pre-2168 flag word from the optional fields and booleans of newer protocols.
     */
    public static function fromPacket(MoveActorDeltaPacket $packet) : int{
        return ($packet->xPos !== null ? self::HAS_X->value : 0)
            | ($packet->yPos !== null ? self::HAS_Y->value : 0)
            | ($packet->zPos !== null ? self::HAS_Z->value : 0)
            | ($packet->pitch !== null ? self::HAS_PITCH->value : 0)
            | ($packet->yaw !== null ? self::HAS_YAW->value : 0)
            | ($packet->headYaw !== null ? self::HAS_HEAD_YAW->value : 0)
            | ($packet->onGround ? self::GROUND->value : 0)
            | ($packet->teleport ? self::TELEPORT->value : 0)
            | ($packet->forceMoveLocalEntity ? self::FORCE_MOVE_LOCAL_ENTITY->value : 0);
    }
}