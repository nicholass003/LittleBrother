<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v41\Serializer;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Legacy\FurnaceRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Legacy\RecipeEntry;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Legacy\ShapedRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Legacy\ShapelessRecipe;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;

/** @since v41 */
class RecipeEntrySerializer implements SerializerInterface{
	use StatelessForkable;

	public const SHAPELESS = 0;
	public const SHAPED = 1;
	public const FURNACE = 2;
	public const FURNACE_DATA = 3;

	public function read(ByteBufferReader $in, CodecType $codec) : RecipeEntry{
		$type = Binary::readInt($in);
		$body = new ByteBufferReader(Binary::readByteArray($in));
		switch($type){
			case self::SHAPELESS:
				return $codec->read(ShapelessRecipe::class, $body);
			case self::SHAPED:
				return $codec->read(ShapedRecipe::class, $body);
			case self::FURNACE:
				return new FurnaceRecipe(Binary::readInt($body), null, $codec->read(ItemStack::class, $body));
			case self::FURNACE_DATA:
				$input = Binary::readInt($body);
				return new FurnaceRecipe(($input >> 16) & 0xffff, $input & 0xffff, $codec->read(ItemStack::class, $body));
			default:
				throw new DataDecodeException("Unknown recipe type $type");
		}
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof RecipeEntry);

		$body = new ByteBufferWriter();
		if($data instanceof ShapelessRecipe){
			$type = self::SHAPELESS;
			$codec->write(ShapelessRecipe::class, $body, $data);
		}elseif($data instanceof ShapedRecipe){
			$type = self::SHAPED;
			$codec->write(ShapedRecipe::class, $body, $data);
		}elseif($data instanceof FurnaceRecipe){
			$type = $data->damage === null ? self::FURNACE : self::FURNACE_DATA;
			Binary::writeInt($body, $data->damage === null ? $data->input : ($data->input << 16) | $data->damage);
			$codec->write(ItemStack::class, $body, $data->result);
		}else{
			throw new \InvalidArgumentException("Unknown recipe " . get_debug_type($data));
		}
		Binary::writeInt($out, $type);
		Binary::writeByteArray($out, $body->getData());
	}
}