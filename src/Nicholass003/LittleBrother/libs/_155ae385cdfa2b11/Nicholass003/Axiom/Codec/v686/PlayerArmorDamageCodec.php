<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v686;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Armor\ArmorSlotAndDamagePair;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\ArmorSlot;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\PlayerArmorDamagePacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class PlayerArmorDamageCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : PlayerArmorDamagePacket{
        $pk = new PlayerArmorDamagePacket();
        $flags = Byte::readUnsigned($in);
        foreach([ArmorSlot::HEAD, ArmorSlot::TORSO, ArmorSlot::LEGS, ArmorSlot::FEET] as $slot){
            if(($flags & (1 << $slot->toPacket())) !== 0){
                $pk->armorSlotAndDamagePairs[] = new ArmorSlotAndDamagePair($slot, VarInt::readSignedInt($in));
            }
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PlayerArmorDamagePacket);
        $damages = [];
        foreach($pk->armorSlotAndDamagePairs as $pair){
            if($pair->slot !== ArmorSlot::BODY){
                $damages[$pair->slot->toPacket()] = $pair->damage;
            }
        }
        ksort($damages);

        $flags = 0;
        foreach($damages as $slot => $damage){
            $flags |= 1 << $slot;
        }
        Byte::writeUnsigned($out, $flags);
        foreach($damages as $damage){
            VarInt::writeSignedInt($out, $damage);
        }
    }
}