<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2259;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\MusicPlaybackState;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ClientboundOnlineMusicPlaybackResponsePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class ClientboundOnlineMusicPlaybackResponseCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ClientboundOnlineMusicPlaybackResponsePacket{
        $pk = new ClientboundOnlineMusicPlaybackResponsePacket();
        $pk->requestId = LE::readUnsignedInt($in);
        $pk->state = MusicPlaybackState::fromPacket(CodecHelper::readString($in));
        $pk->sharedMetadata = CodecHelper::readString($in);
        $pk->playbackContent = CodecHelper::readString($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ClientboundOnlineMusicPlaybackResponsePacket);
        LE::writeUnsignedInt($out, $pk->requestId);
        CodecHelper::writeString($out, $pk->state->toPacket());
        CodecHelper::writeString($out, $pk->sharedMetadata);
        CodecHelper::writeString($out, $pk->playbackContent);
    }
}