<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\v2168\Serializer\SubChunk;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPacketEntryCommon;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPacketHeightMapInfo;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Enum\SubChunkPacketHeightMapType;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * v2168: terrain data and both height maps are optionals, independent of their type bytes.
 */
class SubChunkPacketEntryCommonSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : SubChunkPacketEntryCommon{
		$offset = CodecHelper::readSubChunkOffset($in);
		$requestResult = Byte::readUnsigned($in);
		$terrainData = CodecHelper::readOptional($in, CodecHelper::readString(...));
		$heightMapType = Byte::readUnsigned($in);
		$heightMap = CodecHelper::readOptional($in, fn(ByteBufferReader $in) => $codec->read(SubChunkPacketHeightMapInfo::class, $in));
		$renderHeightMapType = Byte::readUnsigned($in);
		$renderHeightMap = CodecHelper::readOptional($in, fn(ByteBufferReader $in) => $codec->read(SubChunkPacketHeightMapInfo::class, $in));

		return new SubChunkPacketEntryCommon(
			offset: $offset,
			requestResult: $requestResult,
			terrainData: $terrainData,
			heightMap: $heightMap,
			renderHeightMap: $renderHeightMap,
			heightMapType: $heightMapType,
			renderHeightMapType: $renderHeightMapType
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof SubChunkPacketEntryCommon);
		CodecHelper::writeSubChunkOffset($out, $data->offset);
		Byte::writeUnsigned($out, $data->requestResult);
		CodecHelper::writeOptional($out, $data->terrainData, CodecHelper::writeString(...));

		//entries decoded from older protocols carry no type bytes, so they are derived from the data
		Byte::writeUnsigned($out, $data->heightMapType ?? ($data->heightMap === null ? SubChunkPacketHeightMapType::NO_DATA->value : SubChunkPacketHeightMapType::DATA->value));
		CodecHelper::writeOptional($out, $data->heightMap, fn(ByteBufferWriter $out, SubChunkPacketHeightMapInfo $v) => $codec->write(SubChunkPacketHeightMapInfo::class, $out, $v));
		Byte::writeUnsigned($out, $data->renderHeightMapType ?? ($data->renderHeightMap === null ? SubChunkPacketHeightMapType::ALL_COPIED->value : SubChunkPacketHeightMapType::DATA->value));
		CodecHelper::writeOptional($out, $data->renderHeightMap, fn(ByteBufferWriter $out, SubChunkPacketHeightMapInfo $v) => $codec->write(SubChunkPacketHeightMapInfo::class, $out, $v));
	}
}