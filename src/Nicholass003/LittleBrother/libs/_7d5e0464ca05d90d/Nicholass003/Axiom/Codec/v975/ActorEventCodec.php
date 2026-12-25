<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v975;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\ActorEventType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\ActorEventPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class ActorEventCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ActorEventPacket{
        $pk = new ActorEventPacket();
        $pk->actorRuntimeId = CodecHelper::readActorRuntimeId($in);
        $pk->eventId = ActorEventType::fromPacket(Byte::readUnsigned($in));
        $pk->eventData = VarInt::readSignedInt($in);
        $pk->firePosition = CodecHelper::readOptional($in, CodecHelper::readVec3(...));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ActorEventPacket);
        CodecHelper::writeActorRuntimeId($out, $pk->actorRuntimeId);
        Byte::writeUnsigned($out, $pk->eventId->toPacket());
        VarInt::writeSignedInt($out, $pk->eventData);
        CodecHelper::writeOptional($out, $pk->firePosition, CodecHelper::writeVec3(...));
    }
}