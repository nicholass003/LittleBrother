<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\v2168;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Enum\OverrideUpdateType;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\PlayerUpdateEntityOverridesPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

/**
 * v2168: signed actor unique id, and the update type is sent as a varint ordinal followed by its name.
 */
class PlayerUpdateEntityOverridesCodec implements Codec{

    private const NAMES = [
        0 => "clearoverrides",
        1 => "removeoverride",
        2 => "setintoverride",
        3 => "setfloatoverride",
    ];

    public function decode(ByteBufferReader $in, CodecType $codec) : PlayerUpdateEntityOverridesPacket{
        $pk = new PlayerUpdateEntityOverridesPacket();
        $pk->actorRuntimeId = CodecHelper::readActorUniqueId($in);
        $pk->propertyIndex = VarInt::readUnsignedInt($in);
        $ordinal = VarInt::readUnsignedInt($in);
        $name = CodecHelper::readString($in);
        if((self::NAMES[$ordinal] ?? null) !== $name){
            throw new \RuntimeException("Unexpected override update type $ordinal ($name)");
        }
        $pk->updateType = OverrideUpdateType::safe($ordinal);

        if($pk->updateType === OverrideUpdateType::SET_INT_OVERRIDE){
            $pk->overrideValue = LE::readSignedInt($in);
        }elseif($pk->updateType === OverrideUpdateType::SET_FLOAT_OVERRIDE){
            $pk->overrideValue = LE::readFloat($in);
        }

        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PlayerUpdateEntityOverridesPacket);
        CodecHelper::writeActorUniqueId($out, $pk->actorRuntimeId);
        VarInt::writeUnsignedInt($out, $pk->propertyIndex);
        $name = self::NAMES[$pk->updateType->value] ?? throw new \InvalidArgumentException("Unknown override update type {$pk->updateType->name}");
        VarInt::writeUnsignedInt($out, $pk->updateType->value);
        CodecHelper::writeString($out, $name);

        if($pk->updateType === OverrideUpdateType::SET_INT_OVERRIDE){
            if(!is_int($pk->overrideValue)){
                throw new \LogicException("SET_INT_OVERRIDE requires int override value");
            }
            LE::writeSignedInt($out, $pk->overrideValue);
        }elseif($pk->updateType === OverrideUpdateType::SET_FLOAT_OVERRIDE){
            if(!is_float($pk->overrideValue)){
                throw new \LogicException("SET_FLOAT_OVERRIDE requires float override value");
            }
            LE::writeFloat($out, $pk->overrideValue);
        }
    }
}