<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v361\Serializer\Structure;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Structure\StructureSettings;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Vec3;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class StructureSettingsSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : StructureSettings{
		return new StructureSettings(
			paletteName: CodecHelper::readString($in),
			ignoreEntities: CodecHelper::readBool($in),
			ignoreBlocks: CodecHelper::readBool($in),
			allowNonTickingChunks: false,
			dimensions: CodecHelper::readBlockPosition($in),
			offset: CodecHelper::readBlockPosition($in),
			lastTouchedByPlayerID: CodecHelper::readActorUniqueId($in),
			rotation: Byte::readUnsigned($in),
			mirror: Byte::readUnsigned($in),
			animationMode: 0,
			animationSeconds: 0.0,
			integrityValue: LE::readFloat($in),
			integritySeed: LE::readUnsignedInt($in),
			pivot: new Vec3(0.0, 0.0, 0.0)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof StructureSettings);

		CodecHelper::writeString($out, $data->paletteName);
		CodecHelper::writeBool($out, $data->ignoreEntities);
		CodecHelper::writeBool($out, $data->ignoreBlocks);
		CodecHelper::writeBlockPosition($out, $data->dimensions);
		CodecHelper::writeBlockPosition($out, $data->offset);
		CodecHelper::writeActorUniqueId($out, $data->lastTouchedByPlayerID);
		Byte::writeUnsigned($out, $data->rotation);
		Byte::writeUnsigned($out, $data->mirror);
		LE::writeFloat($out, $data->integrityValue);
		LE::writeUnsignedInt($out, $data->integritySeed);
	}
}