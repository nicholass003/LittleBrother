<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v776;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\HudElement;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\HudVisibility;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\SetHudPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class SetHudCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : SetHudPacket{
        $pk = new SetHudPacket();
        $pk->hudElements = CodecHelper::readList(
            $in,
            fn($in) => HudElement::fromPacket(Byte::readUnsigned($in))
        );
        $pk->visibility = HudVisibility::fromPacket(Byte::readUnsigned($in));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof SetHudPacket);
        CodecHelper::writeList(
            $out,
            $pk->hudElements,
            fn($out, HudElement $e) => Byte::writeUnsigned($out, $e->toPacket())
        );
        Byte::writeUnsigned($out, $pk->visibility->toPacket());
    }
}