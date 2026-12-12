<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\ContainerSetDataPacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/ContainerSetDataPacket.php
 *
 * @since v41
 */
class ContainerSetDataCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ContainerSetDataPacket{
        $pk = new ContainerSetDataPacket();
        $pk->windowid = Binary::readByte($in);
        $pk->property = Binary::readShort($in);
        $pk->value = Binary::readShort($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ContainerSetDataPacket);
        Binary::writeByte($out, $pk->windowid);
        Binary::writeShort($out, $pk->property);
        Binary::writeShort($out, $pk->value);
    }
}