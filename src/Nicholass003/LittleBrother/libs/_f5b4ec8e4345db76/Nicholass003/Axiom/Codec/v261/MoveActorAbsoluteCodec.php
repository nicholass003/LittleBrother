<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v261;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\MoveActorAbsoluteFlag;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\MoveActorAbsolutePacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class MoveActorAbsoluteCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : MoveActorAbsolutePacket{
        $pk = new MoveActorAbsolutePacket();
        $pk->actorRuntimeId = CodecHelper::readActorRuntimeId($in);
        $pk->position = CodecHelper::readVec3($in);
        $pk->pitch = CodecHelper::readRotationByte($in);
        $pk->headYaw = CodecHelper::readRotationByte($in);
        $pk->yaw = CodecHelper::readRotationByte($in);
        $pk->flags = CodecHelper::readBool($in) ? MoveActorAbsoluteFlag::GROUND->value : 0;
        $pk->flags |= CodecHelper::readBool($in) ? MoveActorAbsoluteFlag::TELEPORT->value : 0;
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof MoveActorAbsolutePacket);
        CodecHelper::writeActorRuntimeId($out, $pk->actorRuntimeId);
        CodecHelper::writeVec3($out, $pk->position);
        CodecHelper::writeRotationByte($out, $pk->pitch);
        CodecHelper::writeRotationByte($out, $pk->headYaw);
        CodecHelper::writeRotationByte($out, $pk->yaw);
        CodecHelper::writeBool($out, ($pk->flags & MoveActorAbsoluteFlag::GROUND->value) !== 0);
        CodecHelper::writeBool($out, ($pk->flags & MoveActorAbsoluteFlag::TELEPORT->value) !== 0);
    }
}