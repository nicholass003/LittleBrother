<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\MobEffectEvent;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\MobEffectPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class MobEffectCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : MobEffectPacket{
        $pk = new MobEffectPacket();
        $pk->actorRuntimeId = Binary::readLong($in);
        $pk->eventId = MobEffectEvent::fromPacket(Byte::readUnsigned($in));
        $pk->effectId = Byte::readUnsigned($in);
        $pk->amplifier = Byte::readUnsigned($in);
        $pk->particles = CodecHelper::readBool($in);
        $pk->duration = Binary::readInt($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof MobEffectPacket);
        Binary::writeLong($out, $pk->actorRuntimeId);
        Byte::writeUnsigned($out, $pk->eventId->toPacket());
        Byte::writeUnsigned($out, $pk->effectId);
        Byte::writeUnsigned($out, $pk->amplifier);
        CodecHelper::writeBool($out, $pk->particles);
        Binary::writeInt($out, $pk->duration);
    }
}