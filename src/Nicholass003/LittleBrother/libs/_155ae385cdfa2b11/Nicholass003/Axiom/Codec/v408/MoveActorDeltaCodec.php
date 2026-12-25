<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v408;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\MoveActorDeltaFlag;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\MoveActorDeltaPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class MoveActorDeltaCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : MoveActorDeltaPacket{
        $pk = new MoveActorDeltaPacket();
        $pk->actorRuntimeId = CodecHelper::readActorRuntimeId($in);
        $pk->flags = LE::readUnsignedShort($in);

        $flags = $pk->flags;
        $pk->onGround = ($flags & MoveActorDeltaFlag::GROUND->value) !== 0;
        $pk->teleport = ($flags & MoveActorDeltaFlag::TELEPORT->value) !== 0;
        $pk->forceMoveLocalEntity = ($flags & MoveActorDeltaFlag::FORCE_MOVE_LOCAL_ENTITY->value) !== 0;
        if(($flags & MoveActorDeltaFlag::HAS_X->value) !== 0){
            $pk->xDelta = VarInt::readSignedInt($in);
        }
        if(($flags & MoveActorDeltaFlag::HAS_Y->value) !== 0){
            $pk->yDelta = VarInt::readSignedInt($in);
        }
        if(($flags & MoveActorDeltaFlag::HAS_Z->value) !== 0){
            $pk->zDelta = VarInt::readSignedInt($in);
        }
        if(($flags & MoveActorDeltaFlag::HAS_PITCH->value) !== 0){
            $pk->pitch = CodecHelper::readRotationByte($in);
        }
        if(($flags & MoveActorDeltaFlag::HAS_YAW->value) !== 0){
            $pk->yaw = CodecHelper::readRotationByte($in);
        }
        if(($flags & MoveActorDeltaFlag::HAS_HEAD_YAW->value) !== 0){
            $pk->headYaw = CodecHelper::readRotationByte($in);
        }

        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof MoveActorDeltaPacket);
        CodecHelper::writeActorRuntimeId($out, $pk->actorRuntimeId);
        LE::writeUnsignedShort($out, $pk->flags);

        $flags = $pk->flags;
        if(($flags & MoveActorDeltaFlag::HAS_X->value) !== 0){
            VarInt::writeSignedInt($out, $pk->xDelta ?? throw new \InvalidArgumentException("Protocols below 419 need the x movement as a delta"));
        }
        if(($flags & MoveActorDeltaFlag::HAS_Y->value) !== 0){
            VarInt::writeSignedInt($out, $pk->yDelta ?? throw new \InvalidArgumentException("Protocols below 419 need the y movement as a delta"));
        }
        if(($flags & MoveActorDeltaFlag::HAS_Z->value) !== 0){
            VarInt::writeSignedInt($out, $pk->zDelta ?? throw new \InvalidArgumentException("Protocols below 419 need the z movement as a delta"));
        }
        if(($flags & MoveActorDeltaFlag::HAS_PITCH->value) !== 0){
            CodecHelper::writeRotationByte($out, $pk->pitch ?? 0.0);
        }
        if(($flags & MoveActorDeltaFlag::HAS_YAW->value) !== 0){
            CodecHelper::writeRotationByte($out, $pk->yaw ?? 0.0);
        }
        if(($flags & MoveActorDeltaFlag::HAS_HEAD_YAW->value) !== 0){
            CodecHelper::writeRotationByte($out, $pk->headYaw ?? 0.0);
        }
    }
}