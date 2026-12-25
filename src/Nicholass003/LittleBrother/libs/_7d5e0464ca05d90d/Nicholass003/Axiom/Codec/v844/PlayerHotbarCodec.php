<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v844;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\ContainerIds;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\PlayerHotbarPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class PlayerHotbarCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : PlayerHotbarPacket{
        $pk = new PlayerHotbarPacket();
        $pk->selectedHotbarSlot = VarInt::readUnsignedInt($in);
        $pk->rawWindowId = Byte::readUnsigned($in);
        $pk->windowId = ContainerIds::safe($pk->rawWindowId);
        $pk->selectHotbarSlot = CodecHelper::readBool($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PlayerHotbarPacket);
        VarInt::writeUnsignedInt($out, $pk->selectedHotbarSlot);
        $windowId = $pk->rawWindowId !== null && ContainerIds::safe($pk->rawWindowId) === $pk->windowId ? $pk->rawWindowId : $pk->windowId->value;
        Byte::writeUnsigned($out, $windowId);
        CodecHelper::writeBool($out, $pk->selectHotbarSlot);
    }
}