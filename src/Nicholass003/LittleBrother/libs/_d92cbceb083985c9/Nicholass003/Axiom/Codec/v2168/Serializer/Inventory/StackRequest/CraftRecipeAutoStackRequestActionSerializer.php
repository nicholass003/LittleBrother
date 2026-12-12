<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v2168\Serializer\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftRecipeAutoStackRequestAction;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Recipe\RecipeIngredient;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class CraftRecipeAutoStackRequestActionSerializer implements SerializerInterface{
	use StackRequestItemDescriptorTrait;
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : CraftRecipeAutoStackRequestAction{
		$recipeId = CodecHelper::readRecipeNetId($in);
		$repetitions = Byte::readUnsigned($in);
		$ingredients = CodecHelper::readList($in, static fn(ByteBufferReader $in) => new RecipeIngredient(
			descriptor: self::readDescriptor($in),
			count: LE::readUnsignedShort($in)
		));

		return new CraftRecipeAutoStackRequestAction(
			recipeId: $recipeId,
			repetitions: $repetitions,
			repetitions2: $repetitions, //older protocols send the repetitions twice
			ingredients: $ingredients
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof CraftRecipeAutoStackRequestAction);

		CodecHelper::writeRecipeNetId($out, $data->recipeId);
		Byte::writeUnsigned($out, $data->repetitions);
		CodecHelper::writeList($out, $data->ingredients, static function(ByteBufferWriter $out, RecipeIngredient $ingredient) : void{
			self::writeDescriptor($out, $ingredient->descriptor);
			LE::writeUnsignedShort($out, $ingredient->count);
		});
	}
}