<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\MoveEntityPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class MoveEntityCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : MoveEntityPacket{
        $pk = new MoveEntityPacket();
        $pk->actorRuntimeId = CodecHelper::readActorRuntimeId($in);
        $pk->position = CodecHelper::readVec3($in);
        $pk->pitch = CodecHelper::readRotationByte($in);
        $pk->headYaw = CodecHelper::readRotationByte($in);
        $pk->yaw = CodecHelper::readRotationByte($in);
        $pk->onGround = CodecHelper::readBool($in);
        $pk->teleported = CodecHelper::readBool($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof MoveEntityPacket);
        CodecHelper::writeActorRuntimeId($out, $pk->actorRuntimeId);
        CodecHelper::writeVec3($out, $pk->position);
        CodecHelper::writeRotationByte($out, $pk->pitch);
        CodecHelper::writeRotationByte($out, $pk->headYaw);
        CodecHelper::writeRotationByte($out, $pk->yaw);
        CodecHelper::writeBool($out, $pk->onGround);
        CodecHelper::writeBool($out, $pk->teleported);
    }
}