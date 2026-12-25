<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v622;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\CraftingEventPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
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
        $pk->input = CodecHelper::readList($in, fn($i) => $codec->read(ItemStackWrapper::class, $i));
        $pk->output = CodecHelper::readList($in, fn($i) => $codec->read(ItemStackWrapper::class, $i));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof CraftingEventPacket);
        Byte::writeUnsigned($out, $pk->windowId);
        VarInt::writeSignedInt($out, $pk->windowType);
        CodecHelper::writeUuid($out, $pk->recipeUuid);
        CodecHelper::writeList($out, $pk->input, fn($o, $v) => $codec->write(ItemStackWrapper::class, $o, $v));
        CodecHelper::writeList($out, $pk->output, fn($o, $v) => $codec->write(ItemStackWrapper::class, $o, $v));
    }
}