<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\ChangeDimensionPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class ChangeDimensionCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ChangeDimensionPacket{
        $pk = new ChangeDimensionPacket();
        $pk->dimension = VarInt::readSignedInt($in);
        $pk->position = CodecHelper::readVec3($in);
        $pk->respawn = CodecHelper::readBool($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ChangeDimensionPacket);
        VarInt::writeSignedInt($out, $pk->dimension);
        CodecHelper::writeVec3($out, $pk->position);
        CodecHelper::writeBool($out, $pk->respawn);
    }
}