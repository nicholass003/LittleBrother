<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ItemFrameDropItemPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class ItemFrameDropItemCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ItemFrameDropItemPacket{
        $pk = new ItemFrameDropItemPacket();
        $z = Binary::readInt($in);
        $y = Binary::readInt($in);
        $pk->blockPosition = new BlockPosition(Binary::readInt($in), $y, $z);
        $pk->item = $codec->read(ItemStack::class, $in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ItemFrameDropItemPacket);
        Binary::writeInt($out, $pk->blockPosition->z);
        Binary::writeInt($out, $pk->blockPosition->y);
        Binary::writeInt($out, $pk->blockPosition->x);
        $codec->write(ItemStack::class, $out, $pk->item ?? new ItemStack(0, 0, 0, 0, ''));
    }
}