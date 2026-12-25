<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ContainerSetContentPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class ContainerSetContentCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ContainerSetContentPacket{
        $pk = new ContainerSetContentPacket();
        $pk->windowId = VarInt::readUnsignedInt($in);
        $pk->actorUniqueId = CodecHelper::readActorUniqueId($in);
        $pk->slots = CodecHelper::readList($in, fn($in) => $codec->read(ItemStack::class, $in));
        $pk->hotbar = CodecHelper::readList($in, VarInt::readSignedInt(...));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ContainerSetContentPacket);
        VarInt::writeUnsignedInt($out, $pk->windowId);
        CodecHelper::writeActorUniqueId($out, $pk->actorUniqueId);
        CodecHelper::writeList($out, $pk->slots, fn($out, $v) => $codec->write(ItemStack::class, $out, $v));
        CodecHelper::writeList($out, $pk->hotbar, VarInt::writeSignedInt(...));
    }
}