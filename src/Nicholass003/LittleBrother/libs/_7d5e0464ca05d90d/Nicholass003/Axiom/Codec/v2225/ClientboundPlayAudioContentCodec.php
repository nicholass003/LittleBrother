<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v2225;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v2193\PlaySoundCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\AudioContentPlaybackType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\ClientboundPlayAudioContentPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class ClientboundPlayAudioContentCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ClientboundPlayAudioContentPacket{
        $pk = new ClientboundPlayAudioContentPacket();
        $pk->sharedMetadata = CodecHelper::readString($in);
        $pk->playbackContent = CodecHelper::readString($in);
        $pk->playbackType = AudioContentPlaybackType::fromOrdinal(Byte::readUnsigned($in));
        // The embedded PlaySound payload is unchanged from v2193.
        $pk->playSound = (new PlaySoundCodec())->decode($in, $codec);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ClientboundPlayAudioContentPacket);
        CodecHelper::writeString($out, $pk->sharedMetadata);
        CodecHelper::writeString($out, $pk->playbackContent);
        Byte::writeUnsigned($out, $pk->playbackType->toOrdinal());
        (new PlaySoundCodec())->encode($out, $pk->playSound, $codec);
    }
}