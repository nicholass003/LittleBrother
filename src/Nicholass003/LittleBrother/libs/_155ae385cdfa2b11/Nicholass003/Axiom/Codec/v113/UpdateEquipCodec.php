<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\UpdateEquipPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class UpdateEquipCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : UpdateEquipPacket{
        $pk = new UpdateEquipPacket();
        $pk->windowId = Byte::readUnsigned($in);
        $pk->windowType = Byte::readUnsigned($in);
        $pk->windowSlotCount = VarInt::readSignedInt($in);
        $pk->actorUniqueId = CodecHelper::readActorUniqueId($in);
        $pk->nbt = $in->readByteArray($in->getUnreadLength());
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof UpdateEquipPacket);
        Byte::writeUnsigned($out, $pk->windowId);
        Byte::writeUnsigned($out, $pk->windowType);
        VarInt::writeSignedInt($out, $pk->windowSlotCount);
        CodecHelper::writeActorUniqueId($out, $pk->actorUniqueId);
        $out->writeByteArray($pk->nbt);
    }
}