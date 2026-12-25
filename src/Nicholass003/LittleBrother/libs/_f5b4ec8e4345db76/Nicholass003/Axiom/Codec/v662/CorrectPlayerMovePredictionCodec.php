<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v662;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Vec2;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\CorrectPlayerMovePredictionPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class CorrectPlayerMovePredictionCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : CorrectPlayerMovePredictionPacket{
        $pk = new CorrectPlayerMovePredictionPacket();
        $pk->position = CodecHelper::readVec3($in);
        $pk->delta = CodecHelper::readVec3($in);
        $pk->onGround = CodecHelper::readBool($in);
        $pk->tick = VarInt::readUnsignedLong($in);
        $pk->predictionType = Byte::readUnsigned($in);
        $pk->vehicleRotation = new Vec2(0.0, 0.0);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof CorrectPlayerMovePredictionPacket);
        CodecHelper::writeVec3($out, $pk->position);
        CodecHelper::writeVec3($out, $pk->delta);
        CodecHelper::writeBool($out, $pk->onGround);
        VarInt::writeUnsignedLong($out, $pk->tick);
        Byte::writeUnsigned($out, $pk->predictionType);
    }
}