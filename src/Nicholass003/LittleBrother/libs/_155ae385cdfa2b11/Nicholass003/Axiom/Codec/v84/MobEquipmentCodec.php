<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\MobEquipmentPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class MobEquipmentCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : MobEquipmentPacket{
        $pk = new MobEquipmentPacket();
        $pk->actorRuntimeId = Binary::readLong($in);
        $pk->item = $codec->read(ItemStack::class, $in);
        $pk->inventorySlot = Byte::readUnsigned($in);
        $pk->hotbarSlot = Byte::readUnsigned($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof MobEquipmentPacket);
        Binary::writeLong($out, $pk->actorRuntimeId);
        $codec->write(ItemStack::class, $out, $pk->item);
        Byte::writeUnsigned($out, $pk->inventorySlot);
        Byte::writeUnsigned($out, $pk->hotbarSlot);
    }
}