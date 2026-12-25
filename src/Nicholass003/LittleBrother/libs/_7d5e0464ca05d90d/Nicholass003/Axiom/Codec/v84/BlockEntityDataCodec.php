<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\BlockEntityDataPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class BlockEntityDataCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : BlockEntityDataPacket{
        $pk = new BlockEntityDataPacket();
        $pk->blockPosition = $codec->read(BlockPosition::class, $in);
        $pk->nbtData = $in->readByteArray($in->getUnreadLength());
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof BlockEntityDataPacket);
        $codec->write(BlockPosition::class, $out, $pk->blockPosition);
        $out->writeByteArray($pk->nbtData);
    }
}