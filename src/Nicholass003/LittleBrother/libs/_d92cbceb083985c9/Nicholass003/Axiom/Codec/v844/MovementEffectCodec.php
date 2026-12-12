<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v844;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\MovementEffectPacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class MovementEffectCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : MovementEffectPacket{
        $pk = new MovementEffectPacket();
        $pk->actorRuntimeId = CodecHelper::readActorRuntimeId($in);
        $pk->effectType = VarInt::readUnsignedInt($in);
        $pk->duration = VarInt::readUnsignedInt($in);
        $pk->tick = VarInt::readUnsignedLong($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof MovementEffectPacket);
        CodecHelper::writeActorRuntimeId($out, $pk->actorRuntimeId);
        VarInt::writeUnsignedInt($out, $pk->effectType);
        VarInt::writeUnsignedInt($out, $pk->duration);
        VarInt::writeUnsignedLong($out, $pk->tick);
    }
}