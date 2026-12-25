<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v390;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\FullContainerName;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\InventoryContentPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class InventoryContentCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : InventoryContentPacket{
        $pk = new InventoryContentPacket();
        $pk->windowId = VarInt::readUnsignedInt($in);
        $pk->items = CodecHelper::readList($in, fn($i) => $codec->read(ItemStackWrapper::class, $i));
        $pk->containerName = new FullContainerName(0);
        $pk->storage = new ItemStackWrapper(0, new ItemStack(0, 0, 0, 0, ''));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof InventoryContentPacket);
        VarInt::writeUnsignedInt($out, $pk->windowId);
        CodecHelper::writeList($out, $pk->items, fn($o, $v) => $codec->write(ItemStackWrapper::class, $o, $v));
    }
}