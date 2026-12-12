<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\v2225\Serializer;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\DimensionData;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class DimensionDataSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : DimensionData{
		return new DimensionData(
			maxHeight: VarInt::readSignedInt($in),
			minHeight: VarInt::readSignedInt($in),
			generator: VarInt::readSignedInt($in),
			dimensionType: VarInt::readSignedInt($in),
			packId: CodecHelper::readUuid($in),
			defaultBiome: CodecHelper::readString($in),
			cloudHeight: VarInt::readSignedInt($in),
			renderClouds: CodecHelper::readBool($in)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof DimensionData);

		VarInt::writeSignedInt($out, $data->maxHeight);
		VarInt::writeSignedInt($out, $data->minHeight);
		VarInt::writeSignedInt($out, $data->generator);
		VarInt::writeSignedInt($out, $data->dimensionType);
		CodecHelper::writeUuid($out, $data->packId !== '' ? $data->packId : str_repeat("\x00", 16));
		CodecHelper::writeString($out, $data->defaultBiome);
		VarInt::writeSignedInt($out, $data->cloudHeight);
		CodecHelper::writeBool($out, $data->renderClouds);
	}
}