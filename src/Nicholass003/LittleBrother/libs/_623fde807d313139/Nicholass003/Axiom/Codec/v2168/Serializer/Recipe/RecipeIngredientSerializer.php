<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2168\Serializer\Recipe;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Recipe\MolangItemDescriptor;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Recipe\RecipeIngredient;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Recipe\StringIdMetaItemDescriptor;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Recipe\TagItemDescriptor;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Enum\ItemDescriptorType;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class RecipeIngredientSerializer implements SerializerInterface{
	use StatelessForkable;

	/** meta sent along with an empty ingredient */
	private const EMPTY_META = 32767;

	public function read(ByteBufferReader $in, CodecType $codec) : RecipeIngredient{
		$variant = Byte::readUnsigned($in);
		$descriptor = null;
		if($variant === 0){
			$meta = VarInt::readSignedInt($in);
			if($meta !== self::EMPTY_META){
				throw new \RuntimeException("Expected meta " . self::EMPTY_META . " for empty item descriptor, got $meta");
			}
		}elseif($variant === 1){
			$name = CodecHelper::readString($in);
			$descriptor = match(ItemDescriptorType::tryFrom($name)){
				ItemDescriptorType::MOLANG => $codec->read(MolangItemDescriptor::class, $in),
				ItemDescriptorType::TAG => $codec->read(TagItemDescriptor::class, $in),
				ItemDescriptorType::STRING_ID_META => $codec->read(StringIdMetaItemDescriptor::class, $in),
				ItemDescriptorType::EMPTY => null,
				default => throw new \RuntimeException("Unknown item descriptor type $name")
			};
		}else{
			throw new \RuntimeException("Expected 0 or 1 for item descriptor variant, got $variant");
		}

		return new RecipeIngredient(
			descriptor: $descriptor,
			count: VarInt::readSignedInt($in)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof RecipeIngredient);

		$descriptor = $data->descriptor;
		//numeric id and complex alias descriptors only exist before protocol 2168, they are written as empty
		if($descriptor instanceof MolangItemDescriptor || $descriptor instanceof TagItemDescriptor || $descriptor instanceof StringIdMetaItemDescriptor){
			Byte::writeUnsigned($out, 1);
			CodecHelper::writeString($out, $descriptor::ID->value);
			$codec->write($descriptor::class, $out, $descriptor);
		}else{
			Byte::writeUnsigned($out, 0);
			VarInt::writeSignedInt($out, self::EMPTY_META);
		}
		VarInt::writeSignedInt($out, $data->count);
	}
}