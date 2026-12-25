<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v844;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\RequestAbilityType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\RequestAbilityValueType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\RequestAbilityPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class RequestAbilityCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : RequestAbilityPacket{
        $pk = new RequestAbilityPacket();
        $pk->abilityId = RequestAbilityType::fromPacket(VarInt::readSignedInt($in));

        $pk->valueType = $valueType = RequestAbilityValueType::fromPacket(Byte::readUnsigned($in));
        $boolValue = CodecHelper::readBool($in);
        $floatValue = LE::readFloat($in);

        $pk->abilityValue = match($valueType){
            RequestAbilityValueType::BOOL => $boolValue,
            RequestAbilityValueType::FLOAT => $floatValue,
            default => throw new \RuntimeException("Unknown ability value type $valueType->name")
        };

        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof RequestAbilityPacket);
        VarInt::writeSignedInt($out, $pk->abilityId->toPacket());

        [$valueType, $boolValue, $floatValue] = match($pk->valueType){
            RequestAbilityValueType::BOOL => [$pk->valueType->toPacket(), $pk->abilityValue, 0.0],
            RequestAbilityValueType::FLOAT => [$pk->valueType->toPacket(), false, $pk->abilityValue],
            default => throw new \LogicException("Ability value must be bool or float")
        };
        Byte::writeUnsigned($out, $valueType);
        CodecHelper::writeBool($out, $boolValue);
        LE::writeFloat($out, $floatValue);
    }
}