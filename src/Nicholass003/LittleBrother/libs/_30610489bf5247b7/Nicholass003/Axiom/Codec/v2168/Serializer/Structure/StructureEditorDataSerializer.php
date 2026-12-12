<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\v2168\Serializer\Structure;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Structure\StructureEditorData;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Structure\StructureSettings;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Enum\StructureBlockType;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

/**
 * v2168: the filtered name is optional and the redstone save mode is a single byte.
 */
class StructureEditorDataSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : StructureEditorData{
		return new StructureEditorData(
			structureName: CodecHelper::readString($in),
			filteredStructureName: CodecHelper::readOptional($in, CodecHelper::readString(...)),
			structureDataField: CodecHelper::readString($in),
			includePlayers: CodecHelper::readBool($in),
			showBoundingBox: CodecHelper::readBool($in),
			structureBlockType: StructureBlockType::safe(VarInt::readSignedInt($in)),
			structureSettings: $codec->read(StructureSettings::class, $in),
			structureRedstoneSaveMode: Byte::readUnsigned($in)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof StructureEditorData);
		CodecHelper::writeString($out, $data->structureName);
		CodecHelper::writeOptional($out, $data->filteredStructureName, CodecHelper::writeString(...));
		CodecHelper::writeString($out, $data->structureDataField);
		CodecHelper::writeBool($out, $data->includePlayers);
		CodecHelper::writeBool($out, $data->showBoundingBox);
		VarInt::writeSignedInt($out, $data->structureBlockType->value);
		$codec->write(StructureSettings::class, $out, $data->structureSettings);
		Byte::writeUnsigned($out, $data->structureRedstoneSaveMode);
	}
}