<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\Legacy\EntityMetadata;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Legacy\AddPlayerPacket;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/AddPlayerPacket.php
 *
 * @since v41
 */
class AddPlayerCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : AddPlayerPacket{
        $pk = new AddPlayerPacket();
        $pk->uuid = Binary::readUUID($in);
        $pk->username = Binary::readString($in);
        $pk->eid = Binary::readLong($in);
        $pk->x = Binary::readFloat($in);
        $pk->y = Binary::readFloat($in);
        $pk->z = Binary::readFloat($in);
        $pk->speedX = Binary::readFloat($in);
        $pk->speedY = Binary::readFloat($in);
        $pk->speedZ = Binary::readFloat($in);
        $pk->yaw = Binary::readFloat($in);
        $pk->headYaw = Binary::readFloat($in);
        $pk->pitch = Binary::readFloat($in);
        $pk->item = $codec->read(ItemStack::class, $in);
        $pk->metadata = $codec->read(EntityMetadata::class, $in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof AddPlayerPacket);
        Binary::writeUUID($out, $pk->uuid);
        Binary::writeString($out, $pk->username);
        Binary::writeLong($out, $pk->eid);
        Binary::writeFloat($out, $pk->x);
        Binary::writeFloat($out, $pk->y);
        Binary::writeFloat($out, $pk->z);
        Binary::writeFloat($out, $pk->speedX);
        Binary::writeFloat($out, $pk->speedY);
        Binary::writeFloat($out, $pk->speedZ);
        Binary::writeFloat($out, $pk->yaw);
        Binary::writeFloat($out, $pk->headYaw);
        Binary::writeFloat($out, $pk->pitch);
        $codec->write(ItemStack::class, $out, $pk->item);
        $codec->write(EntityMetadata::class, $out, $pk->metadata);
    }
}