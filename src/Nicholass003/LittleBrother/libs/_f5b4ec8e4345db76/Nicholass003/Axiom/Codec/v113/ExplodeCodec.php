<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\ExplodePacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class ExplodeCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ExplodePacket{
        $pk = new ExplodePacket();
        $pk->position = CodecHelper::readVec3($in);
        $pk->radius = VarInt::readSignedInt($in) / 32;
        $pk->records = CodecHelper::readList($in, CodecHelper::readSignedBlockPosition(...));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ExplodePacket);
        CodecHelper::writeVec3($out, $pk->position);
        VarInt::writeSignedInt($out, (int) ($pk->radius * 32));
        CodecHelper::writeList($out, $pk->records, CodecHelper::writeSignedBlockPosition(...));
    }
}