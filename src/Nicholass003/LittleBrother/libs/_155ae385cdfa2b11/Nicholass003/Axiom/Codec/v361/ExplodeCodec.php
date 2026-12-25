<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v361;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ExplodePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class ExplodeCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ExplodePacket{
        $pk = new ExplodePacket();
        $pk->position = CodecHelper::readVec3($in);
        $pk->radius = VarInt::readSignedInt($in) / 32;
        $pk->records = CodecHelper::readList($in, fn($i) => CodecHelper::readSignedBlockPosition($i));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ExplodePacket);
        CodecHelper::writeVec3($out, $pk->position);
        VarInt::writeSignedInt($out, (int) ($pk->radius * 32));
        CodecHelper::writeList($out, $pk->records, fn($o, $v) => CodecHelper::writeSignedBlockPosition($o, $v));
    }
}