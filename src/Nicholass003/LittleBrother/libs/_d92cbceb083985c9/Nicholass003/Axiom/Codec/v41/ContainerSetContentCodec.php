<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\ContainerSetContentPacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\BE;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;

/**
 * Reference: PocketMine-MP bc3dca473, protocol/ContainerSetContentPacket.php
 * The item format of each protocol comes from the CodecType registry.
 *
 * @since v41
 */
class ContainerSetContentCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ContainerSetContentPacket{
        $pk = new ContainerSetContentPacket();
        $pk->windowid = Binary::readByte($in);
        $count = BE::readUnsignedShort($in);
        for($i = 0; $i < $count; ++$i){
            $pk->slots[] = $codec->read(ItemStack::class, $in);
        }
        $count = BE::readUnsignedShort($in);
        if($count > 0 && $pk->windowid !== ContainerSetContentPacket::WINDOW_INVENTORY){
            throw new DataDecodeException("Only the inventory window has a hotbar");
        }
        for($i = 0; $i < $count; ++$i){
            $pk->hotbar[] = Binary::readInt($in);
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ContainerSetContentPacket);
        Binary::writeByte($out, $pk->windowid);
        BE::writeUnsignedShort($out, count($pk->slots));
        foreach($pk->slots as $item){
            $codec->write(ItemStack::class, $out, $item);
        }
        //the hotbar is only sent for the inventory window, other windows send a count of zero
        $hotbar = $pk->windowid === ContainerSetContentPacket::WINDOW_INVENTORY ? $pk->hotbar : [];
        BE::writeUnsignedShort($out, count($hotbar));
        foreach($hotbar as $slot){
            Binary::writeInt($out, $slot);
        }
    }
}