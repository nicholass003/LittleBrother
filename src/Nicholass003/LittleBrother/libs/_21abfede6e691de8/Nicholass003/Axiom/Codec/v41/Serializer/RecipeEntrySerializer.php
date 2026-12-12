<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\v41\Serializer;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Legacy\FurnaceRecipe;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Legacy\RecipeEntry;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Legacy\ShapedRecipe;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Legacy\ShapelessRecipe;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use function count;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/CraftingDataPacket.php
 *
 * @since v41
 */
class RecipeEntrySerializer implements SerializerInterface{
    use StatelessForkable;

    public const SHAPELESS = 0;
    public const SHAPED = 1;
    public const FURNACE = 2;
    public const FURNACE_DATA = 3;

    private const MAX_ITEMS = 64;

    public function read(ByteBufferReader $in, CodecType $codec) : RecipeEntry{
        $type = Binary::readInt($in);
        $body = new ByteBufferReader(Binary::readByteArray($in));
        return match($type){
            self::SHAPELESS => $this->readShapeless($body, $codec),
            self::SHAPED => $this->readShaped($body, $codec),
            self::FURNACE => new FurnaceRecipe(Binary::readInt($body), null, $codec->read(ItemStack::class, $body)),
            self::FURNACE_DATA => $this->readFurnaceData($body, $codec),
            default => throw new DataDecodeException("Unknown recipe type $type")
        };
    }

    public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
        $body = new ByteBufferWriter();
        if($data instanceof ShapelessRecipe){
            $type = self::SHAPELESS;
            Binary::writeInt($body, count($data->ingredients));
            foreach($data->ingredients as $item){
                $codec->write(ItemStack::class, $body, $item);
            }
            $this->writeResults($body, $codec, $data->results, $data->uuid);
        }elseif($data instanceof ShapedRecipe){
            if(count($data->ingredients) !== $data->width * $data->height){
                throw new \InvalidArgumentException("A shaped recipe needs width x height ingredients");
            }
            $type = self::SHAPED;
            Binary::writeInt($body, $data->width);
            Binary::writeInt($body, $data->height);
            foreach($data->ingredients as $item){
                $codec->write(ItemStack::class, $body, $item);
            }
            $this->writeResults($body, $codec, $data->results, $data->uuid);
        }elseif($data instanceof FurnaceRecipe){
            $type = $data->damage === null ? self::FURNACE : self::FURNACE_DATA;
            Binary::writeInt($body, $data->damage === null ? $data->input : ($data->input << 16) | $data->damage);
            $codec->write(ItemStack::class, $body, $data->result);
        }else{
            throw new \InvalidArgumentException("Unknown recipe " . get_debug_type($data));
        }
        Binary::writeInt($out, $type);
        Binary::writeByteArray($out, $body->getData());
    }

    private function readShapeless(ByteBufferReader $in, CodecType $codec) : ShapelessRecipe{
        $ingredients = $this->readItems($in, $codec, Binary::readInt($in));
        [$results, $uuid] = $this->readResults($in, $codec);
        return new ShapelessRecipe($ingredients, $results, $uuid);
    }

    private function readShaped(ByteBufferReader $in, CodecType $codec) : ShapedRecipe{
        $width = Binary::readInt($in);
        $height = Binary::readInt($in);
        if($width < 1 || $height < 1 || $width * $height > self::MAX_ITEMS){
            throw new DataDecodeException("Recipe of $width x $height");
        }
        $ingredients = $this->readItems($in, $codec, $width * $height);
        [$results, $uuid] = $this->readResults($in, $codec);
        return new ShapedRecipe($width, $height, $ingredients, $results, $uuid);
    }

    private function readFurnaceData(ByteBufferReader $in, CodecType $codec) : FurnaceRecipe{
        $combined = Binary::readInt($in);
        return new FurnaceRecipe(($combined >> 16) & 0xffff, $combined & 0xffff, $codec->read(ItemStack::class, $in));
    }

    /** @return ItemStack[] */
    private function readItems(ByteBufferReader $in, CodecType $codec, int $count) : array{
        if($count < 0 || $count > self::MAX_ITEMS){
            throw new DataDecodeException("Recipe with $count items");
        }
        $items = [];
        for($i = 0; $i < $count; ++$i){
            $items[] = $codec->read(ItemStack::class, $in);
        }
        return $items;
    }

    /** @return array{ItemStack[], string} */
    private function readResults(ByteBufferReader $in, CodecType $codec) : array{
        $results = $this->readItems($in, $codec, Binary::readInt($in));
        return [$results, Binary::readUUID($in)];
    }

    /** @param ItemStack[] $results */
    private function writeResults(ByteBufferWriter $out, CodecType $codec, array $results, string $uuid) : void{
        Binary::writeInt($out, count($results));
        foreach($results as $item){
            $codec->write(ItemStack::class, $out, $item);
        }
        Binary::writeUUID($out, $uuid);
    }
}