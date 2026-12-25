<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2168\Serializer\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\ItemDescriptor;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\MolangItemDescriptor;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\StringIdMetaItemDescriptor;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\TagItemDescriptor;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\ItemDescriptorType;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class StackRequestItemDescriptorSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : ?ItemDescriptor{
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

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data === null || $data instanceof ItemDescriptor);

		// numeric id and complex alias descriptors only exist before v2168, they are written as empty
		$type = match(true){
			$data instanceof StringIdMetaItemDescriptor => ItemDescriptorType::STRING_ID_META,
			$data instanceof MolangItemDescriptor => ItemDescriptorType::MOLANG,
			$data instanceof TagItemDescriptor => ItemDescriptorType::TAG,
			default => ItemDescriptorType::EMPTY
		};
		VarInt::writeUnsignedInt($out, $type->toOrdinal());
		Byte::writeUnsigned($out, $type->toOrdinal());

		if($data instanceof StringIdMetaItemDescriptor){
			CodecHelper::writeString($out, $data->id);
			VarInt::writeSignedInt($out, $data->meta);
		}elseif($data instanceof MolangItemDescriptor){
			CodecHelper::writeString($out, $data->molangExpression);
			LE::writeUnsignedShort($out, $data->molangVersion);
		}elseif($data instanceof TagItemDescriptor){
			CodecHelper::writeString($out, $data->tag);
		}
	}
}