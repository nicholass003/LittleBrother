<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\PlayerInputPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class PlayerInputCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : PlayerInputPacket{
        $pk = new PlayerInputPacket();
        $pk->motionX = Binary::readFloat($in);
        $pk->motionY = Binary::readFloat($in);
        $pk->jumping = CodecHelper::readBool($in);
        $pk->sneaking = CodecHelper::readBool($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PlayerInputPacket);
        Binary::writeFloat($out, $pk->motionX);
        Binary::writeFloat($out, $pk->motionY);
        CodecHelper::writeBool($out, $pk->jumping);
        CodecHelper::writeBool($out, $pk->sneaking);
    }
}