<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v2168\Serializer\Recipe;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\FurnaceRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\MultiRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\RecipeWithTypeId;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\ShapedRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\ShapelessRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\SmithingTransformRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\SmithingTrimRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\RecipeType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class RecipeWithTypeIdSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : RecipeWithTypeId{
		$raw = VarInt::readSignedInt($in);
		$typeId = RecipeType::fromPacket($raw);

		return match($typeId){
			RecipeType::SHAPELESS,
			RecipeType::USER_DATA_SHAPELESS,
			RecipeType::SHAPELESS_CHEMISTRY => $codec->get(ShapelessRecipe::class)->read($in, $codec, $typeId),
			RecipeType::SHAPED,
			RecipeType::SHAPED_CHEMISTRY => $codec->get(ShapedRecipe::class)->read($in, $codec, $typeId),
			RecipeType::FURNACE,
			RecipeType::FURNACE_DATA => $codec->get(FurnaceRecipe::class)->read($in, $codec, $typeId),
			RecipeType::MULTI => $codec->get(MultiRecipe::class)->read($in, $codec, $typeId),
			RecipeType::SMITHING_TRANSFORM => $codec->get(SmithingTransformRecipe::class)->read($in, $codec, $typeId),
			RecipeType::SMITHING_TRIM => $codec->get(SmithingTrimRecipe::class)->read($in, $codec, $typeId),
			default => throw new \RuntimeException("Unknown recipe type $typeId->value, raw value $raw")
		};
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof RecipeWithTypeId);

		VarInt::writeSignedInt($out, $data->typeId->toPacket());

		if($data instanceof ShapelessRecipe){
			$codec->write(ShapelessRecipe::class, $out, $data);
		}elseif($data instanceof ShapedRecipe){
			$codec->write(ShapedRecipe::class, $out, $data);
		}elseif($data instanceof FurnaceRecipe){
			$codec->write(FurnaceRecipe::class, $out, $data);
		}elseif($data instanceof MultiRecipe){
			$codec->write(MultiRecipe::class, $out, $data);
		}elseif($data instanceof SmithingTransformRecipe){
			$codec->write(SmithingTransformRecipe::class, $out, $data);
		}elseif($data instanceof SmithingTrimRecipe){
			$codec->write(SmithingTrimRecipe::class, $out, $data);
		}else{
			throw new \RuntimeException("Unknown recipe type " . $data::class);
		}
	}
}