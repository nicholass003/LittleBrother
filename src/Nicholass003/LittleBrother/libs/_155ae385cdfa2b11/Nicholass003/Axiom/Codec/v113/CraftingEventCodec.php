<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\CraftingEventPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class CraftingEventCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : CraftingEventPacket{
        $pk = new CraftingEventPacket();
        $pk->windowId = Byte::readUnsigned($in);
        $pk->windowType = VarInt::readSignedInt($in);
        $pk->recipeUuid = CodecHelper::readUuid($in);
        $pk->input = CodecHelper::readList($in, fn($in) => $codec->read(ItemStack::class, $in));
        $pk->output = CodecHelper::readList($in, fn($in) => $codec->read(ItemStack::class, $in));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof CraftingEventPacket);
        Byte::writeUnsigned($out, $pk->windowId);
        VarInt::writeSignedInt($out, $pk->windowType);
        CodecHelper::writeUuid($out, $pk->recipeUuid);
        CodecHelper::writeList($out, $pk->input, fn($out, $v) => $codec->write(ItemStack::class, $out, $v));
        CodecHelper::writeList($out, $pk->output, fn($out, $v) => $codec->write(ItemStack::class, $out, $v));
    }
}