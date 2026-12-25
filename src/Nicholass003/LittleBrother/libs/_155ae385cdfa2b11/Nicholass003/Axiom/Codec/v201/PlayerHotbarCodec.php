<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v201;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\ContainerIds;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\PlayerHotbarPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\utils\Binary;

class PlayerHotbarCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : PlayerHotbarPacket{
        $pk = new PlayerHotbarPacket();
        $pk->selectedHotbarSlot = VarInt::readUnsignedInt($in);
        $pk->rawWindowId = Byte::readUnsigned($in);
        $pk->windowId = ContainerIds::safe($pk->rawWindowId);
        $pk->slots = CodecHelper::readList($in, fn($i) => Binary::signInt(VarInt::readUnsignedInt($i)));
        $pk->selectHotbarSlot = CodecHelper::readBool($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PlayerHotbarPacket);
        VarInt::writeUnsignedInt($out, $pk->selectedHotbarSlot);
        $windowId = $pk->rawWindowId !== null && ContainerIds::safe($pk->rawWindowId) === $pk->windowId ? $pk->rawWindowId : $pk->windowId->value;
        Byte::writeUnsigned($out, $windowId);
        CodecHelper::writeList($out, $pk->slots, fn($o, $v) => VarInt::writeUnsignedInt($o, Binary::unsignInt($v)));
        CodecHelper::writeBool($out, $pk->selectHotbarSlot);
    }
}