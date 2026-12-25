<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\InventoryActionPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class InventoryActionCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : InventoryActionPacket{
        $pk = new InventoryActionPacket();
        $pk->actionId = VarInt::readUnsignedInt($in);
        $pk->item = $codec->read(ItemStack::class, $in);
        $pk->enchantmentId = VarInt::readSignedInt($in);
        $pk->enchantmentLevel = VarInt::readSignedInt($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof InventoryActionPacket);
        VarInt::writeUnsignedInt($out, $pk->actionId);
        $codec->write(ItemStack::class, $out, $pk->item);
        VarInt::writeSignedInt($out, $pk->enchantmentId);
        VarInt::writeSignedInt($out, $pk->enchantmentLevel);
    }
}