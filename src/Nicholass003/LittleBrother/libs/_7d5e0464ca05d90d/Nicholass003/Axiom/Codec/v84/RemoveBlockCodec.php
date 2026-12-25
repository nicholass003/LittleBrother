<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\RemoveBlockPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class RemoveBlockCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : RemoveBlockPacket{
        $pk = new RemoveBlockPacket();
        $pk->actorRuntimeId = Binary::readLong($in);
        $x = Binary::readInt($in);
        $z = Binary::readInt($in);
        $pk->blockPosition = new BlockPosition($x, Binary::readByte($in), $z);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof RemoveBlockPacket);
        Binary::writeLong($out, $pk->actorRuntimeId);
        Binary::writeInt($out, $pk->blockPosition->x);
        Binary::writeInt($out, $pk->blockPosition->z);
        Binary::writeByte($out, $pk->blockPosition->y);
    }
}