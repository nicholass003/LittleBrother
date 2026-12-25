<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\ContainerSetSlotPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class ContainerSetSlotCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ContainerSetSlotPacket{
        $pk = new ContainerSetSlotPacket();
        $pk->windowId = Byte::readUnsigned($in);
        $pk->slot = VarInt::readSignedInt($in);
        $pk->hotbarSlot = VarInt::readSignedInt($in);
        $pk->item = $codec->read(ItemStack::class, $in);
        $pk->selectedSlot = Byte::readUnsigned($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ContainerSetSlotPacket);
        Byte::writeUnsigned($out, $pk->windowId);
        VarInt::writeSignedInt($out, $pk->slot);
        VarInt::writeSignedInt($out, $pk->hotbarSlot);
        $codec->write(ItemStack::class, $out, $pk->item);
        Byte::writeUnsigned($out, $pk->selectedSlot);
    }
}