<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v354\Serializer\Recipe;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Recipe\IntIdMetaItemDescriptor;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Recipe\RecipeIngredient;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class RecipeIngredientSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : RecipeIngredient{
		$item = $codec->read(ItemStack::class, $in);
		return $item->id === 0 ? new RecipeIngredient(null, 0) : new RecipeIngredient(new IntIdMetaItemDescriptor($item->id, $item->meta), $item->count);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof RecipeIngredient);

		$descriptor = $data->descriptor;
		if($descriptor !== null && !$descriptor instanceof IntIdMetaItemDescriptor){
			throw new \InvalidArgumentException("Protocols below 554 only support recipe ingredients with a numeric id, got " . $descriptor::class);
		}
		$codec->write(ItemStack::class, $out, new ItemStack($descriptor?->id ?? 0, $descriptor?->meta ?? 0, $data->count, 0, ''));
	}
}