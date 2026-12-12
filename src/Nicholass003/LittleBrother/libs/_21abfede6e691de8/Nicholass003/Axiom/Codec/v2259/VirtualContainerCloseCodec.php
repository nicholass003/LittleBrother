<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\v2259;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Enum\VirtualContainerCloseCause;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Enum\VirtualContainerCloseRequestKind;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\VirtualContainerClosePacket;
use pmmp\encoding\Byte;
use pmmp\encoding\VarInt;

class VirtualContainerCloseCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : VirtualContainerClosePacket{
        $pk = new VirtualContainerClosePacket();
        $pk->sessionId = VarInt::readUnsignedLong($in);
        if($pk->sessionId === 0){
            throw new \RuntimeException("The session ID of a virtual container is at least 1");
        }
        $pk->kind = VirtualContainerCloseRequestKind::from(Byte::readUnsigned($in));
        $pk->cause = VirtualContainerCloseCause::from(Byte::readUnsigned($in));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof VirtualContainerClosePacket);
        if($pk->sessionId === 0){
            throw new \InvalidArgumentException("The session ID of a virtual container is at least 1");
        }
        VarInt::writeUnsignedLong($out, $pk->sessionId);
        Byte::writeUnsigned($out, $pk->kind->value);
        Byte::writeUnsigned($out, $pk->cause->value);
    }
}