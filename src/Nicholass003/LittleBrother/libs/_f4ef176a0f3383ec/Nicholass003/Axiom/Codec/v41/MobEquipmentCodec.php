<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Legacy\MobEquipmentPacket;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/MobEquipmentPacket.php
 *
 * @since v41
 */
class MobEquipmentCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : MobEquipmentPacket{
        $pk = new MobEquipmentPacket();
        $pk->eid = Binary::readLong($in);
        $pk->item = $codec->read(ItemStack::class, $in);
        $pk->slot = Binary::readByte($in);
        $pk->selectedSlot = Binary::readByte($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof MobEquipmentPacket);
        Binary::writeLong($out, $pk->eid);
        $codec->write(ItemStack::class, $out, $pk->item);
        Binary::writeByte($out, $pk->slot);
        Binary::writeByte($out, $pk->selectedSlot);
    }
}