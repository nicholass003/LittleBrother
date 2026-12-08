<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\v2225;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\MatchmakingStateOptions;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Enum\MatchmakingState;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet\ClientboundMatchmakingStatePacket;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class ClientboundMatchmakingStateCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ClientboundMatchmakingStatePacket{
        $pk = new ClientboundMatchmakingStatePacket();
        $pk->state = MatchmakingState::fromOrdinal(Byte::readUnsigned($in));
        $pk->destinationName = CodecHelper::readString($in);
        $pk->options = CodecHelper::readOptional($in, fn(ByteBufferReader $in) => $codec->read(MatchmakingStateOptions::class, $in));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ClientboundMatchmakingStatePacket);
        Byte::writeUnsigned($out, $pk->state->toOrdinal());
        CodecHelper::writeString($out, $pk->destinationName);
        CodecHelper::writeOptional($out, $pk->options, fn(ByteBufferWriter $out, MatchmakingStateOptions $v) => $codec->write(MatchmakingStateOptions::class, $out, $v));
    }
}