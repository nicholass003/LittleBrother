<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet\Legacy\CraftingEventPacket;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use function count;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/CraftingEventPacket.php
 *
 * @since v41
 */
class CraftingEventCodec implements Codec{

    //PocketMine-MP reads no more than this many items of each list
    private const MAX_ITEMS = 128;

    public function decode(ByteBufferReader $in, CodecType $codec) : CraftingEventPacket{
        $pk = new CraftingEventPacket();
        $pk->windowId = Binary::readByte($in);
        $pk->type = Binary::readInt($in);
        $pk->id = Binary::readUUID($in);
        $pk->input = $this->readItems($in, $codec);
        $pk->output = $this->readItems($in, $codec);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof CraftingEventPacket);
        Binary::writeByte($out, $pk->windowId);
        Binary::writeInt($out, $pk->type);
        Binary::writeUUID($out, $pk->id);
        foreach([$pk->input, $pk->output] as $items){
            Binary::writeInt($out, count($items));
            foreach($items as $item){
                $codec->write(ItemStack::class, $out, $item);
            }
        }
    }

    /** @return ItemStack[] */
    private function readItems(ByteBufferReader $in, CodecType $codec) : array{
        $count = Binary::readInt($in);
        if($count < 0){
            throw new DataDecodeException("Negative item count");
        }
        $items = [];
        for($i = 0; $i < $count; ++$i){
            $item = $codec->read(ItemStack::class, $in);
            if($i < self::MAX_ITEMS){
                $items[] = $item;
            }
        }
        return $items;
    }
}