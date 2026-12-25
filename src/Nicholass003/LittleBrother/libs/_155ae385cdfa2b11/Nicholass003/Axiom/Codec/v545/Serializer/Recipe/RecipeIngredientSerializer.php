<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v545\Serializer\Recipe;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\IntIdMetaItemDescriptor;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\RecipeIngredient;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class RecipeIngredientSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : RecipeIngredient{
		$id = VarInt::readSignedInt($in);
		if($id === 0){
			return new RecipeIngredient(null, 0);
		}
		$meta = VarInt::readSignedInt($in);
		return new RecipeIngredient(
			descriptor: new IntIdMetaItemDescriptor($id, $meta),
			count: VarInt::readSignedInt($in)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof RecipeIngredient);

		$descriptor = $data->descriptor;
		if($descriptor === null){
			VarInt::writeSignedInt($out, 0);
			return;
		}
		if(!$descriptor instanceof IntIdMetaItemDescriptor){
			throw new \InvalidArgumentException("Protocols below 554 only support recipe ingredients with a numeric id, got " . $descriptor::class);
		}
		VarInt::writeSignedInt($out, $descriptor->id);
		if($descriptor->id !== 0){
			VarInt::writeSignedInt($out, $descriptor->meta);
			VarInt::writeSignedInt($out, $data->count);
		}
	}
}