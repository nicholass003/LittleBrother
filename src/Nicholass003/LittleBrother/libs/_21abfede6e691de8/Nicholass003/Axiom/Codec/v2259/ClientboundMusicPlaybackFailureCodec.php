<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\v2259;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\MusicPlaybackFailureEntry;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\ClientboundMusicPlaybackFailurePacket;

class ClientboundMusicPlaybackFailureCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ClientboundMusicPlaybackFailurePacket{
        $pk = new ClientboundMusicPlaybackFailurePacket();
        $pk->failures = CodecHelper::readList($in, fn($in) => $codec->read(MusicPlaybackFailureEntry::class, $in));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ClientboundMusicPlaybackFailurePacket);
        CodecHelper::writeList($out, $pk->failures, fn($out, $v) => $codec->write(MusicPlaybackFailureEntry::class, $out, $v));
    }
}