<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\v844\Serializer\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftRecipeAutoStackRequestAction;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Recipe\RecipeIngredient;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class CraftRecipeAutoStackRequestActionSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : CraftRecipeAutoStackRequestAction{
		$recipeId = CodecHelper::readRecipeNetId($in);
		$repetitions = Byte::readUnsigned($in);
		$repetitions2 = Byte::readUnsigned($in);
		$ingredients = [];
		for($i = 0, $count = Byte::readUnsigned($in); $i < $count; ++$i){
			$ingredients[] = $codec->read(RecipeIngredient::class, $in);
		}
		return new CraftRecipeAutoStackRequestAction(
			recipeId: $recipeId,
			repetitions: $repetitions,
			repetitions2: $repetitions2,
			ingredients: $ingredients
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof CraftRecipeAutoStackRequestAction);

		CodecHelper::writeRecipeNetId($out, $data->recipeId);
		Byte::writeUnsigned($out, $data->repetitions);
		Byte::writeUnsigned($out, $data->repetitions2);
		Byte::writeUnsigned($out, count($data->ingredients));
		foreach($data->ingredients as $ingredient){
			$codec->write(RecipeIngredient::class, $out, $ingredient);
		}
	}
}