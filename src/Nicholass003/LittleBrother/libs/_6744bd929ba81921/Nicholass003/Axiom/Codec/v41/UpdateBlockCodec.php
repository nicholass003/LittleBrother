<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\UpdateBlockPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/UpdateBlockPacket.php
 *
 * @since v41
 */
class UpdateBlockCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : UpdateBlockPacket{
        $pk = new UpdateBlockPacket();
        $count = Binary::readInt($in);
        for($i = 0; $i < $count; ++$i){
            $x = Binary::readInt($in);
            $z = Binary::readInt($in);
            $y = Binary::readByte($in);
            $id = Binary::readByte($in);
            $combined = Binary::readByte($in);
            //x, z, y, block ID, metadata, flags
            $pk->records[] = [$x, $z, $y, $id, $combined & 0x0f, $combined >> 4];
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof UpdateBlockPacket);
        Binary::writeInt($out, count($pk->records));
        foreach($pk->records as [$x, $z, $y, $id, $meta, $flags]){
            Binary::writeInt($out, $x);
            Binary::writeInt($out, $z);
            Binary::writeByte($out, $y);
            Binary::writeByte($out, $id);
            Binary::writeByte($out, ($flags << 4) | $meta);
        }
    }
}