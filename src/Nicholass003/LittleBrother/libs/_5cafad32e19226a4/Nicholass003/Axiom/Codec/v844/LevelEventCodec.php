<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\v844;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Enum\LevelEventType;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\LevelEventPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class LevelEventCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : LevelEventPacket{
        $pk = new LevelEventPacket();
        $pk->rawEventId = VarInt::readSignedInt($in);
        $pk->eventId = LevelEventType::safe($pk->rawEventId);
        $pk->position = CodecHelper::readVec3($in);
        $pk->eventData = VarInt::readSignedInt($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof LevelEventPacket);
        // the raw id wins unless the enum was changed after decoding
        $eventId = $pk->rawEventId !== null && LevelEventType::safe($pk->rawEventId) === $pk->eventId ? $pk->rawEventId : $pk->eventId->value;
        VarInt::writeSignedInt($out, $eventId);
        CodecHelper::writeVec3Nullable($out, $pk->position);
        VarInt::writeSignedInt($out, $pk->eventData);
    }
}