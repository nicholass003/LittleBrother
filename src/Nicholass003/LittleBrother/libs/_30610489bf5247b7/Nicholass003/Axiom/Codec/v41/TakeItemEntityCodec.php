<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Packet\Legacy\TakeItemEntityPacket;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/TakeItemEntityPacket.php
 *
 * @since v41
 */
class TakeItemEntityCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : TakeItemEntityPacket{
        $pk = new TakeItemEntityPacket();
        $pk->target = Binary::readLong($in);
        $pk->eid = Binary::readLong($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof TakeItemEntityPacket);
        Binary::writeLong($out, $pk->target);
        Binary::writeLong($out, $pk->eid);
    }
}