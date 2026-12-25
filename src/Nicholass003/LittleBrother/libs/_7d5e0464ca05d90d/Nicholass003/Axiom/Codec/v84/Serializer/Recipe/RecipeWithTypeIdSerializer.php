<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer\Recipe;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\FurnaceRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\RecipeWithTypeId;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\ShapedRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\ShapelessRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\RecipeType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;

class RecipeWithTypeIdSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : RecipeWithTypeId{
		$typeId = RecipeType::fromPacket(Binary::readInt($in));
		$body = new ByteBufferReader(Binary::readByteArray($in));
		return match($typeId){
			RecipeType::SHAPELESS => $codec->read(ShapelessRecipe::class, $body),
			RecipeType::SHAPED => $codec->read(ShapedRecipe::class, $body),
			RecipeType::FURNACE,
			RecipeType::FURNACE_DATA => $codec->get(FurnaceRecipe::class)->read($body, $codec, $typeId),
			default => throw new DataDecodeException("Unknown recipe type {$typeId->toPacket()}")
		};
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof RecipeWithTypeId);

		$body = new ByteBufferWriter();
		match($data->typeId){
			RecipeType::SHAPELESS => $codec->write(ShapelessRecipe::class, $body, $data),
			RecipeType::SHAPED => $codec->write(ShapedRecipe::class, $body, $data),
			RecipeType::FURNACE,
			RecipeType::FURNACE_DATA => $codec->write(FurnaceRecipe::class, $body, $data),
			default => throw new \InvalidArgumentException("Protocols below 91 have no recipe type {$data->typeId->name}")
		};
		Binary::writeInt($out, $data->typeId->toPacket());
		Binary::writeByteArray($out, $body->getData());
	}
}