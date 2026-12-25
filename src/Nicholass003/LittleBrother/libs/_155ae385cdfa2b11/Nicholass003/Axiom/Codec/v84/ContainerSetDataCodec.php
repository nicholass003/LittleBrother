<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\ContainerSetDataPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class ContainerSetDataCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ContainerSetDataPacket{
        $pk = new ContainerSetDataPacket();
        $pk->windowId = Byte::readUnsigned($in);
        $pk->property = Binary::readShort($in);
        $pk->value = Binary::readShort($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ContainerSetDataPacket);
        Byte::writeUnsigned($out, $pk->windowId);
        Binary::writeShort($out, $pk->property);
        Binary::writeShort($out, $pk->value);
    }
}