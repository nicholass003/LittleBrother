<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v354\Serializer\Recipe;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Recipe\RecipeIngredient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Recipe\ShapelessRecipe;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\RecipeType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class ShapelessRecipeSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec, RecipeType $typeId = RecipeType::SHAPELESS) : ShapelessRecipe{

		$inputCount = VarInt::readUnsignedInt($in);
		$inputs = [];
		for($i = 0; $i < $inputCount; $i++){
			$inputs[] = $codec->read(RecipeIngredient::class, $in);
		}

		$outputCount = VarInt::readUnsignedInt($in);
		$outputs = [];
		for($i = 0; $i < $outputCount; $i++){
			$outputs[] = $codec->read(ItemStack::class, $in);
		}

		$uuid = CodecHelper::readUuid($in);
		$blockName = CodecHelper::readString($in);

		return new ShapelessRecipe(
			typeId: $typeId,
			recipeId: CodecHelper::uuidToText($uuid),
			inputs: $inputs,
			outputs: $outputs,
			uuid: $uuid,
			blockName: $blockName,
			priority: 0,
			unlockingRequirement: null,
			recipeNetId: 0
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof ShapelessRecipe);

		VarInt::writeUnsignedInt($out, count($data->inputs));
		foreach($data->inputs as $ingredient){
			$codec->write(RecipeIngredient::class, $out, $ingredient);
		}
		VarInt::writeUnsignedInt($out, count($data->outputs));
		foreach($data->outputs as $item){
			$codec->write(ItemStack::class, $out, $item);
		}
		CodecHelper::writeUuid($out, $data->uuid);
		CodecHelper::writeString($out, $data->blockName);
	}
}