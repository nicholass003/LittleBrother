<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\v2168\Serializer\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Recipe\ItemDescriptor;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Recipe\MolangItemDescriptor;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Recipe\StringIdMetaItemDescriptor;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Recipe\TagItemDescriptor;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Enum\ItemDescriptorType;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

/**
 * Item descriptor layout of stack request actions since protocol 2168. It differs from the one used by recipes in
 * CraftingDataPacket, so it cannot go through the registered descriptor serializers.
 */
trait StackRequestItemDescriptorTrait{

	private static function readDescriptor(ByteBufferReader $in) : ?ItemDescriptor{
		$outer = VarInt::readUnsignedInt($in);
		$inner = Byte::readUnsigned($in);
		if($outer !== $inner){
			throw new \RuntimeException("Item descriptor type mismatch: outer type $outer, inner type $inner");
		}

		return match(ItemDescriptorType::fromOrdinal($outer)){
			ItemDescriptorType::EMPTY => null,
			ItemDescriptorType::STRING_ID_META => new StringIdMetaItemDescriptor(
				id: CodecHelper::readString($in),
				meta: VarInt::readSignedInt($in)
			),
			ItemDescriptorType::MOLANG => new MolangItemDescriptor(
				molangExpression: CodecHelper::readString($in),
				molangVersion: LE::readUnsignedShort($in)
			),
			ItemDescriptorType::TAG => new TagItemDescriptor(
				tag: CodecHelper::readString($in)
			),
			default => throw new \RuntimeException("Unknown item descriptor type $outer")
		};
	}

	/**
	 * Descriptors that only exist before protocol 2168 (numeric id, complex alias) have no string identifier to send,
	 * so they are written as empty.
	 */
	private static function writeDescriptor(ByteBufferWriter $out, ?ItemDescriptor $descriptor) : void{
		$type = match(true){
			$descriptor instanceof StringIdMetaItemDescriptor => ItemDescriptorType::STRING_ID_META,
			$descriptor instanceof MolangItemDescriptor => ItemDescriptorType::MOLANG,
			$descriptor instanceof TagItemDescriptor => ItemDescriptorType::TAG,
			default => ItemDescriptorType::EMPTY
		};
		VarInt::writeUnsignedInt($out, $type->toOrdinal());
		Byte::writeUnsigned($out, $type->toOrdinal());

		if($descriptor instanceof StringIdMetaItemDescriptor){
			CodecHelper::writeString($out, $descriptor->id);
			VarInt::writeSignedInt($out, $descriptor->meta);
		}elseif($descriptor instanceof MolangItemDescriptor){
			CodecHelper::writeString($out, $descriptor->molangExpression);
			LE::writeUnsignedShort($out, $descriptor->molangVersion);
		}elseif($descriptor instanceof TagItemDescriptor){
			CodecHelper::writeString($out, $descriptor->tag);
		}
	}
}