<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\AddItemEntityPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/AddItemEntityPacket.php
 *
 * @since v41
 */
class AddItemEntityCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : AddItemEntityPacket{
        $pk = new AddItemEntityPacket();
        $pk->eid = Binary::readLong($in);
        $pk->item = $codec->read(ItemStack::class, $in);
        $pk->x = Binary::readFloat($in);
        $pk->y = Binary::readFloat($in);
        $pk->z = Binary::readFloat($in);
        $pk->speedX = Binary::readFloat($in);
        $pk->speedY = Binary::readFloat($in);
        $pk->speedZ = Binary::readFloat($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof AddItemEntityPacket);
        Binary::writeLong($out, $pk->eid);
        $codec->write(ItemStack::class, $out, $pk->item);
        Binary::writeFloat($out, $pk->x);
        Binary::writeFloat($out, $pk->y);
        Binary::writeFloat($out, $pk->z);
        Binary::writeFloat($out, $pk->speedX);
        Binary::writeFloat($out, $pk->speedY);
        Binary::writeFloat($out, $pk->speedZ);
    }
}