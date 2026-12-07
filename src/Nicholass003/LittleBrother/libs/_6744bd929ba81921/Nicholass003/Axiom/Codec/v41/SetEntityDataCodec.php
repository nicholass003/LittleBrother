<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Legacy\EntityMetadata;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\SetEntityDataPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/SetEntityDataPacket.php
 *
 * @since v41
 */
class SetEntityDataCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : SetEntityDataPacket{
        $pk = new SetEntityDataPacket();
        $pk->eid = Binary::readLong($in);
        $pk->metadata = $codec->read(EntityMetadata::class, $in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof SetEntityDataPacket);
        Binary::writeLong($out, $pk->eid);
        $codec->write(EntityMetadata::class, $out, $pk->metadata);
    }
}