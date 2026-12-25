<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v340;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\WindowTypes;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\UpdateTradePacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class UpdateTradeCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : UpdateTradePacket{
        $pk = new UpdateTradePacket();
        $pk->windowId = Byte::readUnsigned($in);
        $pk->windowType = WindowTypes::fromPacket(Byte::readSigned($in));
        $pk->windowSlotCount = VarInt::readSignedInt($in);
        $pk->merchantTimer = VarInt::readSignedInt($in);
        $pk->isV2Trading = $pk->merchantTimer >= 40;
        $pk->tradeTier = VarInt::readSignedInt($in);
        $pk->isRecipeAddedOnUpdate = CodecHelper::readBool($in);
        $pk->traderActorUniqueId = CodecHelper::readActorUniqueId($in);
        $pk->playerActorUniqueId = CodecHelper::readActorUniqueId($in);
        $pk->displayName = CodecHelper::readString($in);
        $pk->offers = CodecHelper::readNbt($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof UpdateTradePacket);
        Byte::writeUnsigned($out, $pk->windowId);
        Byte::writeSigned($out, $pk->windowType->toPacket());
        VarInt::writeSignedInt($out, $pk->windowSlotCount);
        VarInt::writeSignedInt($out, $pk->merchantTimer === 0 && $pk->isV2Trading ? 40 : $pk->merchantTimer);
        VarInt::writeSignedInt($out, $pk->tradeTier);
        CodecHelper::writeBool($out, $pk->isRecipeAddedOnUpdate);
        CodecHelper::writeActorUniqueId($out, $pk->traderActorUniqueId);
        CodecHelper::writeActorUniqueId($out, $pk->playerActorUniqueId);
        CodecHelper::writeString($out, $pk->displayName);
        CodecHelper::writeNbt($out, $pk->offers);
    }
}