<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\RespawnPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/RespawnPacket.php
 *
 * @since v41
 */
class RespawnCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : RespawnPacket{
        $pk = new RespawnPacket();
        $pk->x = Binary::readFloat($in);
        $pk->y = Binary::readFloat($in);
        $pk->z = Binary::readFloat($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof RespawnPacket);
        Binary::writeFloat($out, $pk->x);
        Binary::writeFloat($out, $pk->y);
        Binary::writeFloat($out, $pk->z);
    }
}