<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\MobArmorEquipmentPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/MobArmorEquipmentPacket.php
 *
 * @since v41
 */
class MobArmorEquipmentCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : MobArmorEquipmentPacket{
        $pk = new MobArmorEquipmentPacket();
        $pk->eid = Binary::readLong($in);
        //helmet, chestplate, leggings and boots
        for($i = 0; $i < MobArmorEquipmentPacket::SLOT_COUNT; ++$i){
            $pk->slots[] = $codec->read(ItemStack::class, $in);
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof MobArmorEquipmentPacket);
        if(count($pk->slots) !== MobArmorEquipmentPacket::SLOT_COUNT){
            throw new \InvalidArgumentException("Armor needs exactly " . MobArmorEquipmentPacket::SLOT_COUNT . " slots");
        }
        Binary::writeLong($out, $pk->eid);
        foreach($pk->slots as $item){
            $codec->write(ItemStack::class, $out, $item);
        }
    }
}