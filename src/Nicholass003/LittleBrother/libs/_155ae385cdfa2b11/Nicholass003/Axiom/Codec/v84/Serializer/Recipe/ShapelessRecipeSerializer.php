<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v84\Serializer\Recipe;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\RecipeIngredient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\ShapelessRecipe;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\RecipeType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use function count;

class ShapelessRecipeSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : ShapelessRecipe{
		$inputs = [];
		for($i = 0, $count = Binary::readInt($in); $i < $count; ++$i){
			$inputs[] = $codec->read(RecipeIngredient::class, $in);
		}
		$outputs = [];
		for($i = 0, $count = Binary::readInt($in); $i < $count; ++$i){
			$outputs[] = $codec->read(ItemStack::class, $in);
		}
		$uuid = Binary::readUUID($in);
		return new ShapelessRecipe(
			typeId: RecipeType::SHAPELESS,
			recipeId: CodecHelper::uuidToText($uuid),
			inputs: $inputs,
			outputs: $outputs,
			uuid: $uuid,
			blockName: 'crafting_table',
			priority: 0,
			unlockingRequirement: null,
			recipeNetId: 0
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof ShapelessRecipe);

		Binary::writeInt($out, count($data->inputs));
		foreach($data->inputs as $ingredient){
			$codec->write(RecipeIngredient::class, $out, $ingredient);
		}
		Binary::writeInt($out, count($data->outputs));
		foreach($data->outputs as $item){
			$codec->write(ItemStack::class, $out, $item);
		}
		Binary::writeUUID($out, $data->uuid);
	}
}