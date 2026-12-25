<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v41\Serializer;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Legacy\ShapedRecipe;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use function count;

/** @since v41 */
class ShapedRecipeSerializer implements SerializerInterface{
	use StatelessForkable;

	private const MAX_ITEMS = 64;

	public function read(ByteBufferReader $in, CodecType $codec) : ShapedRecipe{
		$width = Binary::readInt($in);
		$height = Binary::readInt($in);
		$count = $width * $height;
		if($width < 1 || $height < 1 || $count > self::MAX_ITEMS){
			throw new DataDecodeException("Recipe of $width x $height");
		}
		$ingredients = [];
		for($i = 0; $i < $count; ++$i){
			$ingredients[] = $codec->read(ItemStack::class, $in);
		}

		$count = Binary::readInt($in);
		if($count < 0 || $count > self::MAX_ITEMS){
			throw new DataDecodeException("Recipe with $count items");
		}
		$results = [];
		for($i = 0; $i < $count; ++$i){
			$results[] = $codec->read(ItemStack::class, $in);
		}

		return new ShapedRecipe($width, $height, $ingredients, $results, Binary::readUUID($in));
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof ShapedRecipe);

		if(count($data->ingredients) !== $data->width * $data->height){
			throw new \InvalidArgumentException("A shaped recipe needs width x height ingredients");
		}
		Binary::writeInt($out, $data->width);
		Binary::writeInt($out, $data->height);
		foreach($data->ingredients as $item){
			$codec->write(ItemStack::class, $out, $item);
		}
		Binary::writeInt($out, count($data->results));
		foreach($data->results as $item){
			$codec->write(ItemStack::class, $out, $item);
		}
		Binary::writeUUID($out, $data->uuid);
	}
}