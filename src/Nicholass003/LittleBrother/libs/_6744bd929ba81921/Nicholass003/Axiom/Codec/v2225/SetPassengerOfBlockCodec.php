<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\v2225;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\PassengerOfBlockData;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\SetPassengerOfBlockPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class SetPassengerOfBlockCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : SetPassengerOfBlockPacket{
        $pk = new SetPassengerOfBlockPacket();
        $pk->actorUniqueId = CodecHelper::readActorUniqueId($in);
        $pk->passengerData = CodecHelper::readOptional($in, fn(ByteBufferReader $in) => $codec->read(PassengerOfBlockData::class, $in));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof SetPassengerOfBlockPacket);
        CodecHelper::writeActorUniqueId($out, $pk->actorUniqueId);
        CodecHelper::writeOptional($out, $pk->passengerData, fn(ByteBufferWriter $out, PassengerOfBlockData $v) => $codec->write(PassengerOfBlockData::class, $out, $v));
    }
}