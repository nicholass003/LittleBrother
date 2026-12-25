<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v898;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\LegacyTelemetryEventType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\LegacyTelemetryEventPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class LegacyTelemetryEventCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : LegacyTelemetryEventPacket{
        $pk = new LegacyTelemetryEventPacket();
        $pk->actorUniqueId = CodecHelper::readActorUniqueId($in);
        $pk->type = LegacyTelemetryEventType::fromPacket(VarInt::readSignedInt($in));
        $pk->usePlayerId = CodecHelper::readBool($in);
        $pk->data = $codec->read(LegacyTelemetryData::class, $in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof LegacyTelemetryEventPacket);
        if($pk->data === null){
            throw new \LogicException("LegacyTelemetryEvent requires data");
        }
        CodecHelper::writeActorUniqueId($out, $pk->actorUniqueId);
        VarInt::writeSignedInt($out, $pk->type->toPacket());
        CodecHelper::writeBool($out, $pk->usePlayerId);
        $codec->write(LegacyTelemetryData::class, $out, $pk->data);
    }
}