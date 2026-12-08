<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\v2168\Serializer\Recipe;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Recipe\RecipeIngredient;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Recipe\RecipeUnlockingRequirement;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class RecipeUnlockingRequirementSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : RecipeUnlockingRequirement{
		$unlockingContext = VarInt::readSignedInt($in);
		$ingredients = CodecHelper::readOptional($in, fn($in) => CodecHelper::readList($in, fn($in) => $codec->read(RecipeIngredient::class, $in)));

		return new RecipeUnlockingRequirement(
			unlockingIngredients: $ingredients,
			unlockingContext: $unlockingContext
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof RecipeUnlockingRequirement);

		//older protocols only know "no ingredients" (always unlocked) or a list of ingredients (no special context)
		VarInt::writeSignedInt($out, $data->unlockingContext ?? ($data->unlockingIngredients === null ? 1 : 0));
		CodecHelper::writeOptional($out, $data->unlockingIngredients, fn($out, $list) => CodecHelper::writeList($out, $list, fn($out, $i) => $codec->write(RecipeIngredient::class, $out, $i)));
	}
}