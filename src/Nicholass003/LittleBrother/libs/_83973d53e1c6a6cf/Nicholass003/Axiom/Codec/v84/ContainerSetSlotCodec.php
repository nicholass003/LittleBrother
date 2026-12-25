<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ContainerSetSlotPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class ContainerSetSlotCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ContainerSetSlotPacket{
        $pk = new ContainerSetSlotPacket();
        $pk->windowId = Byte::readUnsigned($in);
        $pk->slot = Binary::readShort($in);
        $pk->hotbarSlot = Binary::readShort($in);
        $pk->item = $codec->read(ItemStack::class, $in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ContainerSetSlotPacket);
        Byte::writeUnsigned($out, $pk->windowId);
        Binary::writeShort($out, $pk->slot);
        Binary::writeShort($out, $pk->hotbarSlot);
        $codec->write(ItemStack::class, $out, $pk->item);
    }
}