<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v408;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\ActorFallPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class ActorFallCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ActorFallPacket{
        $pk = new ActorFallPacket();
        $pk->actorRuntimeId = CodecHelper::readActorRuntimeId($in);
        $pk->fallDistance = LE::readFloat($in);
        $pk->isInVoid = CodecHelper::readBool($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ActorFallPacket);
        CodecHelper::writeActorRuntimeId($out, $pk->actorRuntimeId);
        LE::writeFloat($out, $pk->fallDistance);
        CodecHelper::writeBool($out, $pk->isInVoid);
    }
}