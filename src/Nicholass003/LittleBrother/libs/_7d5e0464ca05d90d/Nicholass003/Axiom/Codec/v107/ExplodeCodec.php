<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v107;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ExplodePacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class ExplodeCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ExplodePacket{
        $pk = new ExplodePacket();
        $pk->position = CodecHelper::readVec3($in);
        $pk->radius = LE::readFloat($in);
        $pk->records = CodecHelper::readList($in, CodecHelper::readBlockPosition(...));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ExplodePacket);
        CodecHelper::writeVec3($out, $pk->position);
        LE::writeFloat($out, $pk->radius);
        CodecHelper::writeList($out, $pk->records, CodecHelper::writeBlockPosition(...));
    }
}