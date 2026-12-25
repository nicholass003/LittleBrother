<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\MetadataPropertyType;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use function strlen;

class MetadataEntrySerializer implements SerializerInterface{
	use StatelessForkable;

	private const END = 0x7f;

	public function read(ByteBufferReader $in, CodecType $codec) : ?MetadataEntry{
		$header = Byte::readUnsigned($in);
		if($header === self::END){
			return null;
		}
		$type = MetadataPropertyType::fromPacket($header >> 5);
		return new MetadataEntry($header & 0x1f, $type, match($type){
			MetadataPropertyType::BYTE => Byte::readSigned($in),
			MetadataPropertyType::SHORT => LE::readSignedShort($in),
			MetadataPropertyType::INT => LE::readSignedInt($in),
			MetadataPropertyType::FLOAT => LE::readFloat($in),
			MetadataPropertyType::STRING => $in->readByteArray(LE::readUnsignedShort($in)),
			MetadataPropertyType::COMPOUND_TAG => new ItemStack(id: LE::readSignedShort($in), count: Byte::readUnsigned($in), meta: LE::readSignedShort($in), blockRuntimeId: 0, rawExtraData: ''),
			MetadataPropertyType::BLOCK_POS => new BlockPosition(LE::readSignedInt($in), LE::readSignedInt($in), LE::readSignedInt($in)),
			MetadataPropertyType::LONG => LE::readSignedLong($in)
		});
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		if($data === null){
			Byte::writeUnsigned($out, self::END);
			return;
		}
		assert($data instanceof MetadataEntry);
		$header = ($data->type->toPacket() << 5) | $data->id;
		if($data->id < 0 || $data->id > 0x1f || $data->type === MetadataPropertyType::VEC3 || $header === self::END){
			throw new \InvalidArgumentException("Metadata $data->id of type {$data->type->name} cannot be written");
		}
		Byte::writeUnsigned($out, $header);
		switch($data->type){
			case MetadataPropertyType::BYTE:
				Byte::writeSigned($out, $data->value);
				break;
			case MetadataPropertyType::SHORT:
				LE::writeSignedShort($out, $data->value);
				break;
			case MetadataPropertyType::INT:
				LE::writeSignedInt($out, $data->value);
				break;
			case MetadataPropertyType::FLOAT:
				LE::writeFloat($out, $data->value);
				break;
			case MetadataPropertyType::STRING:
				LE::writeUnsignedShort($out, strlen($data->value));
				$out->writeByteArray($data->value);
				break;
			case MetadataPropertyType::COMPOUND_TAG:
				LE::writeSignedShort($out, $data->value->id);
				Byte::writeUnsigned($out, $data->value->count);
				LE::writeSignedShort($out, $data->value->meta);
				break;
			case MetadataPropertyType::BLOCK_POS:
				LE::writeSignedInt($out, $data->value->x);
				LE::writeSignedInt($out, $data->value->y);
				LE::writeSignedInt($out, $data->value->z);
				break;
			case MetadataPropertyType::LONG:
				LE::writeSignedLong($out, $data->value);
				break;
		}
	}
}