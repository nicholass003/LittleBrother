<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\EntityEventPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/EntityEventPacket.php
 *
 * @since v41
 */
class EntityEventCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : EntityEventPacket{
        $pk = new EntityEventPacket();
        $pk->eid = Binary::readLong($in);
        $pk->event = Binary::readByte($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof EntityEventPacket);
        Binary::writeLong($out, $pk->eid);
        Binary::writeByte($out, $pk->event);
    }
}