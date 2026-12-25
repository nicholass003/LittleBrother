<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\PlayStatusType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\PlayStatusPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class PlayStatusCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : PlayStatusPacket{
        $pk = new PlayStatusPacket();
        $pk->status = PlayStatusType::fromPacket(Binary::readInt($in));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PlayStatusPacket);
        Binary::writeInt($out, $pk->status->toPacket());
    }
}