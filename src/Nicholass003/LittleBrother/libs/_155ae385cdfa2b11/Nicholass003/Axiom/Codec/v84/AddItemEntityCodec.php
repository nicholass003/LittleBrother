<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\AddItemEntityPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class AddItemEntityCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : AddItemEntityPacket{
        $pk = new AddItemEntityPacket();
        $pk->actorRuntimeId = Binary::readLong($in);
        $pk->actorUniqueId = $pk->actorRuntimeId;
        $pk->item = $codec->read(ItemStack::class, $in);
        $pk->position = $codec->read(Vec3::class, $in);
        $pk->motion = $codec->read(Vec3::class, $in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof AddItemEntityPacket);
        Binary::writeLong($out, $pk->actorRuntimeId);
        $codec->write(ItemStack::class, $out, $pk->item);
        $codec->write(Vec3::class, $out, $pk->position);
        $codec->write(Vec3::class, $out, $pk->motion);
    }
}