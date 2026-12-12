<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\v2259;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Enum\AudioContentPlaybackType;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\ClientboundPlayAudioContentPacket;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class ClientboundPlayAudioContentCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ClientboundPlayAudioContentPacket{
        $pk = new ClientboundPlayAudioContentPacket();
        $pk->sharedMetadata = CodecHelper::readString($in);
        $pk->playbackContent = CodecHelper::readString($in);
        $pk->playbackType = self::typeFromName(CodecHelper::readString($in));
        $pk->playSound = (new PlaySoundCodec())->decode($in, $codec);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ClientboundPlayAudioContentPacket);
        CodecHelper::writeString($out, $pk->sharedMetadata);
        CodecHelper::writeString($out, $pk->playbackContent);
        CodecHelper::writeString($out, self::nameFromType($pk->playbackType));
        (new PlaySoundCodec())->encode($out, $pk->playSound, $codec);
    }

    private static function typeFromName(string $name) : AudioContentPlaybackType{
        return match($name){
            "music" => AudioContentPlaybackType::MUSIC,
            "sound" => AudioContentPlaybackType::SOUND,
            "concurrentmusic" => AudioContentPlaybackType::CONCURRENT_MUSIC,
            default => throw new \RuntimeException("Unknown audio content playback type $name")
        };
    }

    private static function nameFromType(AudioContentPlaybackType $type) : string{
        return match($type){
            AudioContentPlaybackType::MUSIC => "music",
            AudioContentPlaybackType::SOUND => "sound",
            AudioContentPlaybackType::CONCURRENT_MUSIC => "concurrentmusic"
        };
    }
}