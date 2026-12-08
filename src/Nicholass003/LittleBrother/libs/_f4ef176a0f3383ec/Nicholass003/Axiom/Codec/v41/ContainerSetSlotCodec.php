<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Legacy\ContainerSetSlotPacket;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\BE;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/ContainerSetSlotPacket.php
 *
 * @since v41
 */
class ContainerSetSlotCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ContainerSetSlotPacket{
        $pk = new ContainerSetSlotPacket();
        $pk->windowid = Binary::readByte($in);
        $pk->slot = BE::readUnsignedShort($in);
        $pk->hotbarSlot = BE::readUnsignedShort($in);
        $pk->item = $codec->read(ItemStack::class, $in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ContainerSetSlotPacket);
        Binary::writeByte($out, $pk->windowid);
        BE::writeUnsignedShort($out, $pk->slot);
        BE::writeUnsignedShort($out, $pk->hotbarSlot);
        $codec->write(ItemStack::class, $out, $pk->item);
    }
}