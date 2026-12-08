<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\PlayerActionPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/PlayerActionPacket.php
 *
 * @since v41
 */
class PlayerActionCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : PlayerActionPacket{
        $pk = new PlayerActionPacket();
        $pk->eid = Binary::readLong($in);
        $pk->action = Binary::readInt($in);
        $pk->x = Binary::readInt($in);
        $pk->y = Binary::readInt($in);
        $pk->z = Binary::readInt($in);
        $pk->face = Binary::readInt($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PlayerActionPacket);
        Binary::writeLong($out, $pk->eid);
        Binary::writeInt($out, $pk->action);
        Binary::writeInt($out, $pk->x);
        Binary::writeInt($out, $pk->y);
        Binary::writeInt($out, $pk->z);
        Binary::writeInt($out, $pk->face);
    }
}