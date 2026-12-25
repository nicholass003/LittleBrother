<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\TelemetryEventPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class TelemetryEventCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : TelemetryEventPacket{
        $pk = new TelemetryEventPacket();
        $pk->actorUniqueId = Binary::readLong($in);
        $pk->eventId = Binary::readInt($in);
        $pk->fromDimension = Binary::readInt($in);
        $pk->toDimension = Binary::readInt($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof TelemetryEventPacket);
        Binary::writeLong($out, $pk->actorUniqueId);
        Binary::writeInt($out, $pk->eventId);
        Binary::writeInt($out, $pk->fromDimension);
        Binary::writeInt($out, $pk->toDimension);
    }
}