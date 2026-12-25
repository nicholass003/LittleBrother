<?php

/*
 * Copyright (c) 2024 - present nicholass003
 *        _      _           _                ___   ___ ____
 *       (_)    | |         | |              / _ \ / _ \___ \
 *  _ __  _  ___| |__   ___ | | __ _ ___ ___| | | | | | |__) |
 * | '_ \| |/ __| '_ \ / _ \| |/ _` / __/ __| | | | | | |__ <
 * | | | | | (__| | | | (_) | | (_| \__ \__ \ |_| | |_| |__) |
 * |_| |_|_|\___|_| |_|\___/|_|\__,_|___/___/\___/ \___/____/
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author  nicholass003
 * @link    https://github.com/nicholass003/
 *
 *
 */

declare(strict_types=1);

namespace Nicholass003\LittleBrother\Convert\Block;

use Nicholass003\LittleBrother\Convert\BiomeTranslator;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\block\Block;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\serializer\ChunkSerializer;
use pocketmine\world\format\PalettedBlockArray;
use function chr;
use function count;
use function max;
use function min;
use function pack;
use function str_repeat;

final class FlatChunkConverter{

	public const HEIGHT_MAP_SIZE = 512;

	private const MIN_SUB_CHUNK = 0;
	private const MAX_SUB_CHUNK = 15;
	private const SUB_CHUNK_VERSION = 8;
	private const SUB_CHUNK_VERSION_WITH_INDEX = 9;
	private const BIOME_SUB_CHUNK = 4;
	private const COPY_PREVIOUS_BIOMES = 127;

	public function __construct(
		private BiomeTranslator $biomeTranslator
	){}

	/** @return array{string, int} */
	public function convert(int $protocol, string $payload, int $subChunkCount, int $dimensionId) : array{
		$reader = new ByteBufferReader($payload);
		$writer = new ByteBufferWriter();
		[$min, $max] = ChunkSerializer::getDimensionChunkBounds($dimensionId);

		$count = 0;
		$blocks = [];
		for($i = 0; $i < $subChunkCount; $i++){
			$isVisible = $min + $i >= self::MIN_SUB_CHUNK && $min + $i <= self::MAX_SUB_CHUNK;
			$subChunk = $this->convertStorages($reader, $isVisible ? $writer : new ByteBufferWriter(), $protocol);
			if($isVisible){
				$blocks[] = $subChunk;
				$count++;
			}
		}

		if($protocol < ProtocolVersion::CHUNK_WITHOUT_HEIGHT_MAP){
			$writer->writeByteArray(self::createHeightMap($blocks));
		}
		$writer->writeByteArray($this->readBiomes($reader, $protocol, $min, $max));
		$writer->writeByteArray($reader->readByteArray($reader->getUnreadLength())); //border blocks and tiles

		return [$writer->getData(), $count];
	}

	private function convertStorages(ByteBufferReader $reader, ByteBufferWriter $writer, int $protocol) : ?PalettedBlockArray{
		$version = Byte::readUnsigned($reader);
		if($version !== self::SUB_CHUNK_VERSION && $version !== self::SUB_CHUNK_VERSION_WITH_INDEX){
			throw new \UnexpectedValueException("Unexpected subchunk version $version");
		}
		$storageCount = Byte::readUnsigned($reader);
		if($version === self::SUB_CHUNK_VERSION_WITH_INDEX){
			Byte::readUnsigned($reader);
		}
		Byte::writeUnsigned($writer, self::SUB_CHUNK_VERSION);
		Byte::writeUnsigned($writer, $storageCount);
		$blocks = null;
		for($i = 0; $i < $storageCount; $i++){
			$flags = Byte::readUnsigned($reader);
			$bitsPerBlock = $flags >> 1;
			if($bitsPerBlock !== 0){
				Byte::writeUnsigned($writer, $flags);
				$words = $reader->readByteArray(PalettedBlockArray::getExpectedWordArraySize($bitsPerBlock));
				$writer->writeByteArray($words);
				$paletteSize = VarInt::readSignedInt($reader);
				VarInt::writeSignedInt($writer, $paletteSize);
			}else{
				$words = "";
				$paletteSize = 1;
				if($protocol >= ProtocolVersion::SINGLE_VALUE_PALETTE){
					Byte::writeUnsigned($writer, $flags);
				}else{
					Byte::writeUnsigned($writer, (1 << 1) | ($flags & 1));
					$writer->writeByteArray(str_repeat("\x00", PalettedBlockArray::getExpectedWordArraySize(1)));
					VarInt::writeSignedInt($writer, $paletteSize);
				}
			}
			$palette = [];
			while($paletteSize-- > 0){
				VarInt::writeSignedInt($writer, $palette[] = VarInt::readSignedInt($reader));
			}
			if($protocol < ProtocolVersion::CHUNK_WITHOUT_HEIGHT_MAP){
				$blocks ??= PalettedBlockArray::fromData($bitsPerBlock, $words, $palette);
			}
		}
		return $blocks;
	}

	/** @param list<PalettedBlockArray|null> $subChunks */
	private static function createHeightMap(array $subChunks) : string{
		$air = TypeConverter::getInstance()->getBlockTranslator()->internalIdToNetworkId(Block::EMPTY_STATE_ID);
		$heights = [];
		for($z = 0; $z < 16; $z++){
			for($x = 0; $x < 16; $x++){
				$heights[] = self::getHeight($subChunks, $x, $z, $air);
			}
		}
		return pack("v*", ...$heights);
	}

	/** @param list<PalettedBlockArray|null> $subChunks */
	private static function getHeight(array $subChunks, int $x, int $z, int $air) : int{
		for($i = count($subChunks) - 1; $i >= 0; $i--){
			$blocks = $subChunks[$i];
			if($blocks === null || $blocks->getPalette() === [$air]){
				continue;
			}
			for($y = 15; $y >= 0; $y--){
				if($blocks->get($x, $y, $z) !== $air){
					return ($i << 4) + $y + 1;
				}
			}
		}
		return 0;
	}

	private function readBiomes(ByteBufferReader $reader, int $protocol, int $min, int $max) : string{
		$wanted = max($min, min($max, self::BIOME_SUB_CHUNK));
		$biomes = null;
		for($y = $min; $y <= $max; $y++){
			$bitsPerBlock = Byte::readUnsigned($reader) >> 1;
			if($bitsPerBlock === self::COPY_PREVIOUS_BIOMES){
				continue;
			}
			$words = "";
			$paletteSize = 1;
			if($bitsPerBlock !== 0){
				$words = $reader->readByteArray(PalettedBlockArray::getExpectedWordArraySize($bitsPerBlock));
				$paletteSize = VarInt::readSignedInt($reader);
			}
			$palette = [];
			while($paletteSize-- > 0){
				$palette[] = VarInt::readSignedInt($reader);
			}
			if($y <= $wanted){
				$biomes = [$bitsPerBlock, $words, $palette];
			}
		}
		if($biomes === null){
			throw new \UnexpectedValueException("Chunk without biomes");
		}

		[$bitsPerBlock, $words, $palette] = $biomes;
		if($bitsPerBlock === 0){
			return str_repeat(chr($this->biomeTranslator->serverToClient($protocol, $palette[0])), 256);
		}
		$array = PalettedBlockArray::fromData($bitsPerBlock, $words, $palette);
		$result = "";
		for($z = 0; $z < 16; $z++){
			for($x = 0; $x < 16; $x++){
				$result .= chr($this->biomeTranslator->serverToClient($protocol, $array->get($x, 0, $z)));
			}
		}
		return $result;
	}
}
