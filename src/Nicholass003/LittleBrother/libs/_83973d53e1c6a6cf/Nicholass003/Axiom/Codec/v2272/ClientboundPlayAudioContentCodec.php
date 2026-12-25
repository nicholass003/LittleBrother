<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v2272;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v2259\PlaySoundCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\AudioContentPlaybackType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\ClientboundPlayAudioContentPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class ClientboundPlayAudioContentCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ClientboundPlayAudioContentPacket{
        $pk = new ClientboundPlayAudioContentPacket();
        $pk->sharedMetadata = CodecHelper::readString($in);
        $pk->playbackContent = CodecHelper::readString($in);
        $pk->playbackType = AudioContentPlaybackType::fromPacket(CodecHelper::readString($in));
        $pk->playSound = (new PlaySoundCodec())->decode($in, $codec);
        $pk->fadeOutSeconds = LE::readFloat($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ClientboundPlayAudioContentPacket);
        CodecHelper::writeString($out, $pk->sharedMetadata);
        CodecHelper::writeString($out, $pk->playbackContent);
        CodecHelper::writeString($out, $pk->playbackType->toPacket());
        (new PlaySoundCodec())->encode($out, $pk->playSound, $codec);
        LE::writeFloat($out, $pk->fadeOutSeconds);
    }
}