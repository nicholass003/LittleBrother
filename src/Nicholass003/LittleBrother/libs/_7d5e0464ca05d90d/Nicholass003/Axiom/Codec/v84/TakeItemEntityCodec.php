<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\TakeItemEntityPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class TakeItemEntityCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : TakeItemEntityPacket{
        $pk = new TakeItemEntityPacket();
        $pk->itemActorRuntimeId = Binary::readLong($in);
        $pk->takerActorRuntimeId = Binary::readLong($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof TakeItemEntityPacket);
        Binary::writeLong($out, $pk->itemActorRuntimeId);
        Binary::writeLong($out, $pk->takerActorRuntimeId);
    }
}