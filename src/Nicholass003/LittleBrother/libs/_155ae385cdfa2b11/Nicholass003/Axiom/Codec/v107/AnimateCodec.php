<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\AnimatePacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class AnimateCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : AnimatePacket{
        $pk = new AnimatePacket();
        $pk->action = VarInt::readSignedInt($in);
        $pk->actorRuntimeId = CodecHelper::readActorRuntimeId($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof AnimatePacket);
        VarInt::writeSignedInt($out, $pk->action);
        CodecHelper::writeActorRuntimeId($out, $pk->actorRuntimeId);
    }
}