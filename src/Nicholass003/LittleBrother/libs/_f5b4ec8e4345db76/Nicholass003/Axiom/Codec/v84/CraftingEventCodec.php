<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\CraftingEventPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use function count;

class CraftingEventCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : CraftingEventPacket{
        $pk = new CraftingEventPacket();
        $pk->windowId = Byte::readUnsigned($in);
        $pk->windowType = Binary::readInt($in);
        $pk->recipeUuid = Binary::readUUID($in);
        for($i = 0, $count = Binary::readInt($in); $i < $count; ++$i){
            $pk->input[] = $codec->read(ItemStack::class, $in);
        }
        for($i = 0, $count = Binary::readInt($in); $i < $count; ++$i){
            $pk->output[] = $codec->read(ItemStack::class, $in);
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof CraftingEventPacket);
        Byte::writeUnsigned($out, $pk->windowId);
        Binary::writeInt($out, $pk->windowType);
        Binary::writeUUID($out, $pk->recipeUuid);
        Binary::writeInt($out, count($pk->input));
        foreach($pk->input as $v){
            $codec->write(ItemStack::class, $out, $v);
        }
        Binary::writeInt($out, count($pk->output));
        foreach($pk->output as $v){
            $codec->write(ItemStack::class, $out, $v);
        }
    }
}