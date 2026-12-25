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

namespace Nicholass003\LittleBrother\Protocol\Transition;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition;
use Nicholass003\LittleBrother\Convert\Block\FlatChunkConverter;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;
use function chr;
use function count;
use function intdiv;
use function max;
use function min;
use function ord;
use function pack;
use function str_repeat;
use function strlen;
use function substr;
use function unpack;

final class ChunkConverter{
	private const SUB_CHUNK_VERSION = 0;
	private const SUB_CHUNK_HEIGHT = 16;
	private const COLUMNS = 256;
	private const BLOCKS = 4096;
	private const HALF_BLOCKS = 2048;

	private const OLDEST_SUB_CHUNKS = 8;
	private const OLDEST_HIGHEST_BLOCK = 127;
	private const PLAINS_COLOR = 0x8db360;

	//the server does not send any light, covered places would be black
	private const OPEN_LIGHT = 0x0f;
	private const COVERED_LIGHT = 0x08;

	/** @var array<int, string> */
	private array $lightColumns = [];

	public function __construct(
		private TileConverter $tiles
	){
		for($covered = 0; $covered <= self::SUB_CHUNK_HEIGHT; $covered++){
			$column = "";
			for($y = 0; $y < self::SUB_CHUNK_HEIGHT; $y += 2){
				$column .= chr(self::getLight($y, $covered) | (self::getLight($y + 1, $covered) << 4));
			}
			$this->lightColumns[$covered] = $column;
		}
	}

	private static function getLight(int $y, int $covered) : int{
		return $y < $covered ? self::COVERED_LIGHT : self::OPEN_LIGHT;
	}

	/** @return list<Packet\Packet> */
	public function convert(TransitionSession $session, Packet\LevelChunkPacket $packet) : array{
		$reader = new ByteBufferReader($packet->payload);
		$ids = $metas = [];
		for($i = 0; $i < $packet->subChunkCount; $i++){
			$version = Byte::readUnsigned($reader);
			if($version !== self::SUB_CHUNK_VERSION){
				throw new \UnexpectedValueException("Unexpected subchunk version $version");
			}
			$ids[] = $reader->readByteArray(self::BLOCKS);
			$metas[] = $reader->readByteArray(self::HALF_BLOCKS);
		}
		$heightMap = $reader->readByteArray(FlatChunkConverter::HEIGHT_MAP_SIZE);
		$biomes = $reader->readByteArray(self::COLUMNS);
		$reader->readByteArray(Byte::readUnsigned($reader)); //border blocks
		VarInt::readSignedInt($reader); //extra data
		$tiles = $this->tiles->convert($session->protocol, $reader->readByteArray($reader->getUnreadLength()));

		/** @var array<int, int> $heights */
		$heights = unpack("v*", $heightMap);

		$result = new Transition\FullChunkDataPacket();
		$result->chunkX = $packet->position->x;
		$result->chunkZ = $packet->position->z;
		$result->data = $session->protocol < ProtocolVersion::SUB_CHUNKS ?
			$this->createColumns($ids, $metas, $heights, $biomes) . $tiles :
			$this->createSubChunks($ids, $metas, $heights) . $heightMap . $biomes . chr(0) . chr(0) . $tiles;
		return [$result];
	}

	/**
	 * @param list<string>    $ids
	 * @param list<string>    $metas
	 * @param array<int, int> $heights
	 */
	private function createSubChunks(array $ids, array $metas, array $heights) : string{
		$result = chr(count($ids));
		foreach($ids as $i => $subChunk){
			$result .= chr(self::SUB_CHUNK_VERSION) . $subChunk . $metas[$i];
			for($column = 0; $column < self::COLUMNS; $column++){
				$result .= $this->getLightColumn($heights, $column >> 4, $column & 0x0f, $i);
			}
			$result .= str_repeat("\x00", self::HALF_BLOCKS);
		}
		return $result;
	}

	/** @param array<int, int> $heights */
	private function getLightColumn(array $heights, int $x, int $z, int $subChunk) : string{
		return $this->lightColumns[max(0, min(self::SUB_CHUNK_HEIGHT, $heights[(($z << 4) | $x) + 1] - $subChunk * self::SUB_CHUNK_HEIGHT))];
	}

	/**
	 * @param list<string>    $ids
	 * @param list<string>    $metas
	 * @param array<int, int> $heights
	 */
	private function createColumns(array $ids, array $metas, array $heights, string $biomes) : string{
		$allIds = $allMetas = $light = "";
		$noIds = str_repeat("\x00", self::SUB_CHUNK_HEIGHT);
		$noMetas = str_repeat("\x00", intdiv(self::SUB_CHUNK_HEIGHT, 2));
		for($column = 0; $column < self::COLUMNS; $column++){
			for($i = 0; $i < self::OLDEST_SUB_CHUNKS; $i++){
				$allIds .= isset($ids[$i]) ? substr($ids[$i], $column * self::SUB_CHUNK_HEIGHT, self::SUB_CHUNK_HEIGHT) : $noIds;
				$allMetas .= isset($metas[$i]) ? substr($metas[$i], $column * strlen($noMetas), strlen($noMetas)) : $noMetas;
				$light .= $this->getLightColumn($heights, $column >> 4, $column & 0x0f, $i);
			}
		}
		$oldestHeights = $colors = "";
		for($i = 0; $i < self::COLUMNS; $i++){
			$oldestHeights .= chr(min($heights[$i + 1], self::OLDEST_HIGHEST_BLOCK));
			$colors .= pack("N", (ord($biomes[$i]) << 24) | self::PLAINS_COLOR);
		}
		return $allIds . $allMetas . $light . str_repeat("\x00", strlen($light)) . $oldestHeights . $colors . LE::packUnsignedInt(0);
	}
}