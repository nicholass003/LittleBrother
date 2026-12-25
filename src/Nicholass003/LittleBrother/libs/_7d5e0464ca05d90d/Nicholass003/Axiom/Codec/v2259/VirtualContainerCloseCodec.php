<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v2259;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\VirtualContainerCloseCause;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\VirtualContainerCloseRequestKind;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\VirtualContainerClosePacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class VirtualContainerCloseCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : VirtualContainerClosePacket{
        $pk = new VirtualContainerClosePacket();
        $pk->sessionId = VarInt::readUnsignedLong($in);
        if($pk->sessionId === 0){
            throw new \RuntimeException("The session ID of a virtual container is at least 1");
        }
        $pk->kind = VirtualContainerCloseRequestKind::fromPacket(Byte::readUnsigned($in));
        $pk->cause = VirtualContainerCloseCause::fromPacket(Byte::readUnsigned($in));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof VirtualContainerClosePacket);
        if($pk->sessionId === 0){
            throw new \InvalidArgumentException("The session ID of a virtual container is at least 1");
        }
        VarInt::writeUnsignedLong($out, $pk->sessionId);
        Byte::writeUnsigned($out, $pk->kind->toPacket());
        Byte::writeUnsigned($out, $pk->cause->toPacket());
    }
}