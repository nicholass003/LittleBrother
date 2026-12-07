<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\v45;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\RequestChunkRadiusPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * A real 0.14.0 client sends this packet, although PocketMine-MP 05530bedc still had it commented
 * out. Reference for the layout: PocketMine-MP ac482621a (protocol 60),
 * protocol/RequestChunkRadiusPacket.php
 *
 * @since v45
 */
class RequestChunkRadiusCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : RequestChunkRadiusPacket{
        $pk = new RequestChunkRadiusPacket();
        $pk->radius = Binary::readInt($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof RequestChunkRadiusPacket);
        Binary::writeInt($out, $pk->radius);
    }
}