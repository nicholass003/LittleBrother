<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v819\Serializer\Biome;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Biome\BiomeDefinitionData;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Biome\ChunkGen\BiomeDefinitionChunkGenData;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class BiomeDefinitionDataSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : BiomeDefinitionData{
		$nameIndex = LE::readUnsignedShort($in);
		$id = CodecHelper::readOptional($in, LE::readUnsignedShort(...));
		$temperature = LE::readFloat($in);
		$downfall = LE::readFloat($in);
		$redSporeDensity = LE::readFloat($in);
		$blueSporeDensity = LE::readFloat($in);
		$ashDensity = LE::readFloat($in);
		$whiteAshDensity = LE::readFloat($in);
		$depth = LE::readFloat($in);
		$scale = LE::readFloat($in);
		$mapWaterColor = LE::readUnsignedInt($in);
		$hasRain = CodecHelper::readBool($in);
		$tagIndexes = CodecHelper::readOptional($in, fn($i) => CodecHelper::readList($i, LE::readUnsignedShort(...)));
		$chunkGenData = CodecHelper::readOptional($in, fn($i) => $codec->read(BiomeDefinitionChunkGenData::class, $i));

		return new BiomeDefinitionData(
			nameIndex: $nameIndex,
			id: $id ?? 0xffff,
			temperature: $temperature,
			downfall: $downfall,
			foliageSnow: 0.0,
			depth: $depth,
			scale: $scale,
			mapWaterColor: $mapWaterColor,
			hasRain: $hasRain,
			tagIndexes: $tagIndexes,
			chunkGenData: $chunkGenData,
			redSporeDensity: $redSporeDensity,
			blueSporeDensity: $blueSporeDensity,
			ashDensity: $ashDensity,
			whiteAshDensity: $whiteAshDensity
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof BiomeDefinitionData);

		LE::writeUnsignedShort($out, $data->nameIndex);
		CodecHelper::writeOptional($out, $data->id === 0xffff ? null : $data->id, LE::writeUnsignedShort(...));
		LE::writeFloat($out, $data->temperature);
		LE::writeFloat($out, $data->downfall);
		LE::writeFloat($out, $data->redSporeDensity);
		LE::writeFloat($out, $data->blueSporeDensity);
		LE::writeFloat($out, $data->ashDensity);
		LE::writeFloat($out, $data->whiteAshDensity);
		LE::writeFloat($out, $data->depth);
		LE::writeFloat($out, $data->scale);
		LE::writeUnsignedInt($out, $data->mapWaterColor);
		CodecHelper::writeBool($out, $data->hasRain);
		CodecHelper::writeOptional($out, $data->tagIndexes, fn($o, $v) => CodecHelper::writeList($o, $v, LE::writeUnsignedShort(...)));
		CodecHelper::writeOptional($out, $data->chunkGenData, fn($o, $v) => $codec->write(BiomeDefinitionChunkGenData::class, $o, $v));
	}
}