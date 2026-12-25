<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v84\Serializer\Recipe;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Recipe\FurnaceRecipe;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\RecipeType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class FurnaceRecipeSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec, RecipeType $typeId = RecipeType::FURNACE) : FurnaceRecipe{
		$input = Binary::readInt($in);
		$hasMeta = $typeId === RecipeType::FURNACE_DATA;
		return new FurnaceRecipe(
			typeId: $typeId,
			inputId: $hasMeta ? ($input >> 16) & 0xffff : $input,
			inputMeta: $hasMeta ? $input & 0xffff : null,
			result: $codec->read(ItemStack::class, $in),
			blockName: 'furnace'
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof FurnaceRecipe);

		Binary::writeInt($out, $data->typeId === RecipeType::FURNACE_DATA ? ($data->inputId << 16) | ($data->inputMeta & 0xffff) : $data->inputId);
		$codec->write(ItemStack::class, $out, $data->result);
	}
}