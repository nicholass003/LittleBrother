<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v2259;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\VirtualContainerOpenPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\VarInt;

class VirtualContainerOpenCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : VirtualContainerOpenPacket{
        $pk = new VirtualContainerOpenPacket();
        $pk->containerId = Byte::readUnsigned($in);
        $pk->sessionId = VarInt::readUnsignedLong($in);
        $pk->title = CodecHelper::readString($in);
        $pk->slots = CodecHelper::readList($in, fn($in) => $codec->read(ItemStackWrapper::class, $in));
        if($pk->slots === []){
            throw new \RuntimeException("A virtual container needs at least 1 slot");
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof VirtualContainerOpenPacket);
        if($pk->slots === []){
            throw new \InvalidArgumentException("A virtual container needs at least 1 slot");
        }
        Byte::writeUnsigned($out, $pk->containerId);
        VarInt::writeUnsignedLong($out, $pk->sessionId);
        CodecHelper::writeString($out, $pk->title);
        CodecHelper::writeList($out, $pk->slots, fn($out, $v) => $codec->write(ItemStackWrapper::class, $out, $v));
    }
}