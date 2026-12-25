<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v786;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\PlayerInputPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class PlayerInputCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : PlayerInputPacket{
        $pk = new PlayerInputPacket();
        $pk->motion = CodecHelper::readVec2($in);
        $pk->jumping = CodecHelper::readBool($in);
        $pk->sneaking = CodecHelper::readBool($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PlayerInputPacket);
        CodecHelper::writeVec2($out, $pk->motion);
        CodecHelper::writeBool($out, $pk->jumping);
        CodecHelper::writeBool($out, $pk->sneaking);
    }
}