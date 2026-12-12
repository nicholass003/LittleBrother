<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\UseItemPacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/UseItemPacket.php
 *
 * @since v41
 */
class UseItemCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : UseItemPacket{
        $pk = new UseItemPacket();
        $pk->x = Binary::readInt($in);
        $pk->y = Binary::readInt($in);
        $pk->z = Binary::readInt($in);
        $pk->face = Binary::readByte($in);
        $pk->fx = Binary::readFloat($in);
        $pk->fy = Binary::readFloat($in);
        $pk->fz = Binary::readFloat($in);
        $pk->posX = Binary::readFloat($in);
        $pk->posY = Binary::readFloat($in);
        $pk->posZ = Binary::readFloat($in);
        $pk->item = $codec->read(ItemStack::class, $in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof UseItemPacket);
        Binary::writeInt($out, $pk->x);
        Binary::writeInt($out, $pk->y);
        Binary::writeInt($out, $pk->z);
        Binary::writeByte($out, $pk->face);
        Binary::writeFloat($out, $pk->fx);
        Binary::writeFloat($out, $pk->fy);
        Binary::writeFloat($out, $pk->fz);
        Binary::writeFloat($out, $pk->posX);
        Binary::writeFloat($out, $pk->posY);
        Binary::writeFloat($out, $pk->posZ);
        $codec->write(ItemStack::class, $out, $pk->item);
    }
}