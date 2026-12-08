<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\RemoveBlockPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/RemoveBlockPacket.php
 *
 * @since v41
 */
class RemoveBlockCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : RemoveBlockPacket{
        $pk = new RemoveBlockPacket();
        $pk->eid = Binary::readLong($in);
        $pk->x = Binary::readInt($in);
        $pk->z = Binary::readInt($in);
        $pk->y = Binary::readByte($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof RemoveBlockPacket);
        Binary::writeLong($out, $pk->eid);
        Binary::writeInt($out, $pk->x);
        Binary::writeInt($out, $pk->z);
        Binary::writeByte($out, $pk->y);
    }
}