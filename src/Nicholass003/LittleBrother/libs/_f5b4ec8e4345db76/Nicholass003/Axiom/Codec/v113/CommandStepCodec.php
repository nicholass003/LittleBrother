<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\CommandStepPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class CommandStepCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : CommandStepPacket{
        $pk = new CommandStepPacket();
        $pk->command = CodecHelper::readString($in);
        $pk->overload = CodecHelper::readString($in);
        $pk->unknown1 = VarInt::readUnsignedInt($in);
        $pk->currentStep = VarInt::readUnsignedInt($in);
        $pk->done = CodecHelper::readBool($in);
        $pk->clientId = VarInt::readUnsignedLong($in);
        $pk->inputJson = CodecHelper::readString($in);
        $pk->outputJson = CodecHelper::readString($in);
        $pk->unknown2 = Byte::readUnsigned($in);
        $pk->unknown3 = Byte::readUnsigned($in);
        $pk->actorUniqueId = CodecHelper::readActorUniqueId($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof CommandStepPacket);
        CodecHelper::writeString($out, $pk->command);
        CodecHelper::writeString($out, $pk->overload);
        VarInt::writeUnsignedInt($out, $pk->unknown1);
        VarInt::writeUnsignedInt($out, $pk->currentStep);
        CodecHelper::writeBool($out, $pk->done);
        VarInt::writeUnsignedLong($out, $pk->clientId);
        CodecHelper::writeString($out, $pk->inputJson);
        CodecHelper::writeString($out, $pk->outputJson);
        Byte::writeUnsigned($out, $pk->unknown2);
        Byte::writeUnsigned($out, $pk->unknown3);
        CodecHelper::writeActorUniqueId($out, $pk->actorUniqueId);
    }
}