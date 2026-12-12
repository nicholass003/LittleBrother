<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\v2225;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Sound\AudioContentRegistrationEntry;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Packet\ServerboundRegisterAudioContentPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class ServerboundRegisterAudioContentCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ServerboundRegisterAudioContentPacket{
        $pk = new ServerboundRegisterAudioContentPacket();
        $pk->registrations = CodecHelper::readList($in, fn(ByteBufferReader $in) => $codec->read(AudioContentRegistrationEntry::class, $in));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ServerboundRegisterAudioContentPacket);
        CodecHelper::writeList($out, $pk->registrations, fn(ByteBufferWriter $out, AudioContentRegistrationEntry $v) => $codec->write(AudioContentRegistrationEntry::class, $out, $v));
    }
}