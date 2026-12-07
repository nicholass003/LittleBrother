<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\SetSpawnPositionPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/SetSpawnPositionPacket.php
 *
 * @since v41
 */
class SetSpawnPositionCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : SetSpawnPositionPacket{
        $pk = new SetSpawnPositionPacket();
        $pk->x = Binary::readInt($in);
        $pk->y = Binary::readInt($in);
        $pk->z = Binary::readInt($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof SetSpawnPositionPacket);
        Binary::writeInt($out, $pk->x);
        Binary::writeInt($out, $pk->y);
        Binary::writeInt($out, $pk->z);
    }
}