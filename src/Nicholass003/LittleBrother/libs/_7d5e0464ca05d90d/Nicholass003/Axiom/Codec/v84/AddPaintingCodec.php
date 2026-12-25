<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\AddPaintingPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class AddPaintingCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : AddPaintingPacket{
        $pk = new AddPaintingPacket();
        $pk->actorRuntimeId = Binary::readLong($in);
        $pk->actorUniqueId = $pk->actorRuntimeId;
        $pk->blockPosition = $codec->read(BlockPosition::class, $in);
        $pk->direction = Binary::readInt($in);
        $pk->title = Binary::readString($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof AddPaintingPacket);
        Binary::writeLong($out, $pk->actorRuntimeId);
        $codec->write(BlockPosition::class, $out, $pk->blockPosition);
        Binary::writeInt($out, $pk->direction);
        Binary::writeString($out, $pk->title);
    }
}