<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Legacy\RecipeEntry;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\CraftingDataPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use function count;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/CraftingDataPacket.php
 *
 * @since v41
 */
class CraftingDataCodec implements Codec{

    private const MAX_ENTRIES = 4096;

    public function decode(ByteBufferReader $in, CodecType $codec) : CraftingDataPacket{
        $pk = new CraftingDataPacket();
        $count = Binary::readInt($in);
        if($count < 0 || $count > self::MAX_ENTRIES){
            throw new DataDecodeException("Crafting data with $count entries");
        }
        for($i = 0; $i < $count; ++$i){
            $pk->entries[] = $codec->read(RecipeEntry::class, $in);
        }
        $pk->cleanRecipes = Binary::readByte($in) !== 0;
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof CraftingDataPacket);
        Binary::writeInt($out, count($pk->entries));
        foreach($pk->entries as $entry){
            $codec->write(RecipeEntry::class, $out, $entry);
        }
        Binary::writeByte($out, $pk->cleanRecipes ? 1 : 0);
    }
}