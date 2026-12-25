<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v41\Serializer;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Legacy\ShapelessRecipe;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use function count;

/** @since v41 */
class ShapelessRecipeSerializer implements SerializerInterface{
	use StatelessForkable;

	private const MAX_ITEMS = 64;

	public function read(ByteBufferReader $in, CodecType $codec) : ShapelessRecipe{
		$count = Binary::readInt($in);
		if($count < 0 || $count > self::MAX_ITEMS){
			throw new DataDecodeException("Recipe with $count items");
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

		return new ShapelessRecipe($ingredients, $results, Binary::readUUID($in));
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof ShapelessRecipe);

		Binary::writeInt($out, count($data->ingredients));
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