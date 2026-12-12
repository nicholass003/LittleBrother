<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Legacy\EntityMetadata;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\AddEntityPacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use function count;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/AddEntityPacket.php
 *
 * @since v41
 */
class AddEntityCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : AddEntityPacket{
        $pk = new AddEntityPacket();
        $pk->eid = Binary::readLong($in);
        $pk->type = Binary::readInt($in);
        $pk->x = Binary::readFloat($in);
        $pk->y = Binary::readFloat($in);
        $pk->z = Binary::readFloat($in);
        $pk->speedX = Binary::readFloat($in);
        $pk->speedY = Binary::readFloat($in);
        $pk->speedZ = Binary::readFloat($in);
        $pk->yaw = Binary::readFloat($in);
        $pk->pitch = Binary::readFloat($in);
        $pk->metadata = $codec->read(EntityMetadata::class, $in);
        $links = Binary::readShort($in);
        for($i = 0; $i < $links; ++$i){
            //the entity, the one it is linked to and the kind of link
            $pk->links[] = [Binary::readLong($in), Binary::readLong($in), Binary::readByte($in)];
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof AddEntityPacket);
        Binary::writeLong($out, $pk->eid);
        Binary::writeInt($out, $pk->type);
        Binary::writeFloat($out, $pk->x);
        Binary::writeFloat($out, $pk->y);
        Binary::writeFloat($out, $pk->z);
        Binary::writeFloat($out, $pk->speedX);
        Binary::writeFloat($out, $pk->speedY);
        Binary::writeFloat($out, $pk->speedZ);
        Binary::writeFloat($out, $pk->yaw);
        Binary::writeFloat($out, $pk->pitch);
        $codec->write(EntityMetadata::class, $out, $pk->metadata);
        Binary::writeShort($out, count($pk->links));
        foreach($pk->links as [$entity, $linked, $type]){
            Binary::writeLong($out, $entity);
            Binary::writeLong($out, $linked);
            Binary::writeByte($out, $type);
        }
    }
}