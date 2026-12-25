<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer\Recipe;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\RecipeIngredient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\ShapedRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\RecipeType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use function count;

class ShapedRecipeSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : ShapedRecipe{
		$width = Binary::readInt($in);
		$height = Binary::readInt($in);
		$input = [];
		for($row = 0; $row < $height; ++$row){
			$input[$row] = [];
			for($column = 0; $column < $width; ++$column){
				$input[$row][] = $codec->read(RecipeIngredient::class, $in);
			}
		}
		$output = [];
		for($i = 0, $count = Binary::readInt($in); $i < $count; ++$i){
			$output[] = $codec->read(ItemStack::class, $in);
		}
		$uuid = Binary::readUUID($in);
		return new ShapedRecipe(
			typeId: RecipeType::SHAPED,
			recipeId: CodecHelper::uuidToText($uuid),
			input: $input,
			output: $output,
			uuid: $uuid,
			blockName: 'crafting_table',
			priority: 0,
			symmetric: true,
			unlockingRequirement: null,
			recipeNetId: 0
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof ShapedRecipe);

		Binary::writeInt($out, count($data->input[0] ?? []));
		Binary::writeInt($out, count($data->input));
		foreach($data->input as $row){
			foreach($row as $ingredient){
				$codec->write(RecipeIngredient::class, $out, $ingredient);
			}
		}
		Binary::writeInt($out, count($data->output));
		foreach($data->output as $item){
			$codec->write(ItemStack::class, $out, $item);
		}
		Binary::writeUUID($out, $data->uuid);
	}
}