<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\EntityFallPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class EntityFallCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : EntityFallPacket{
        $pk = new EntityFallPacket();
        $pk->actorRuntimeId = CodecHelper::readActorRuntimeId($in);
        $pk->fallDistance = LE::readFloat($in);
        $pk->isInVoid = CodecHelper::readBool($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof EntityFallPacket);
        CodecHelper::writeActorRuntimeId($out, $pk->actorRuntimeId);
        LE::writeFloat($out, $pk->fallDistance);
        CodecHelper::writeBool($out, $pk->isInVoid);
    }
}