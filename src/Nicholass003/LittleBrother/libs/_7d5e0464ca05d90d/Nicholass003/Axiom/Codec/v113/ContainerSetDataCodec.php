<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ContainerSetDataPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class ContainerSetDataCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ContainerSetDataPacket{
        $pk = new ContainerSetDataPacket();
        $pk->windowId = Byte::readUnsigned($in);
        $pk->property = VarInt::readSignedInt($in);
        $pk->value = VarInt::readSignedInt($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ContainerSetDataPacket);
        Byte::writeUnsigned($out, $pk->windowId);
        VarInt::writeSignedInt($out, $pk->property);
        VarInt::writeSignedInt($out, $pk->value);
    }
}