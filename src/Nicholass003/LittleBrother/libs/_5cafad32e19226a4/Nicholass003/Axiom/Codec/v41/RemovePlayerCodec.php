<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\RemovePlayerPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/RemovePlayerPacket.php
 *
 * @since v41
 */
class RemovePlayerCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : RemovePlayerPacket{
        $pk = new RemovePlayerPacket();
        $pk->eid = Binary::readLong($in);
        $pk->clientId = Binary::readUUID($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof RemovePlayerPacket);
        Binary::writeLong($out, $pk->eid);
        Binary::writeUUID($out, $pk->clientId);
    }
}