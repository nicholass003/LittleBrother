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

namespace Nicholass003\LittleBrother\Legacy\World;

use pocketmine\world\format\Chunk;
use function chr;
use function implode;
use function pack;
use function str_repeat;

final class TerrainSerializer{
	public const HEIGHT = 128;
	private const SUB_CHUNKS = self::HEIGHT >> 4;
	private const BIOME_PLAINS = 1;
	private const PLAINS_COLOR = 0x8db360;

	/** @var array<int, int> local copy of the mapping, this loop runs 32768 times per chunk */
	private array $mapped = [];

	public function __construct(private BlockMapper $blocks){}

	/** @param Chunk|null $chunk null for a chunk the world does not have */
	public function serialize(?Chunk $chunk) : string{
		$ids = [];
		$data = [];
		$skyLight = [];
		$heights = [];

		//the block layer of every sub chunk that holds anything
		$layers = [];
		for($index = 0; $chunk !== null && $index < self::SUB_CHUNKS; ++$index){
			$layer = $chunk->getSubChunk($index)->getBlockLayers()[0] ?? null;
			if($layer !== null){
				$layers[$index << 4] = $layer;
			}
		}

		for($x = 0; $x < 16; ++$x){
			for($z = 0; $z < 16; ++$z){
				$column = str_repeat("\x00", self::HEIGHT);
				$metadata = [];
				$highest = -1;
				foreach($layers as $base => $layer){
					for($y = 0; $y < 16; ++$y){
						$state = $layer->get($x, $y, $z);
						$block = $this->mapped[$state] ??= $this->blocks->map($state);
						if($block !== BlockMapper::AIR){
							$highest = $base | $y;
							$column[$highest] = chr($block >> 4);
							$metadata[$highest] = $block & 0x0f;
						}
					}
				}
				$ids[] = $column;

				//one nibble per block, so a byte holds y and y + 1
				$columnData = "";
				$columnSky = "";
				for($y = 0; $y < self::HEIGHT; $y += 2){
					$columnData .= chr(($metadata[$y] ?? 0) | (($metadata[$y + 1] ?? 0) << 4));
					$columnSky .= chr(($y > $highest ? 0x0f : 0) | ($y + 1 > $highest ? 0xf0 : 0));
				}
				$data[] = $columnData;
				$skyLight[] = $columnSky;
				//unlike the block arrays, the height map is ordered z, x
				$heights[($z << 4) | $x] = chr($highest < 0 ? 0 : $highest);
			}
		}

		$heightMap = "";
		for($i = 0; $i < 256; ++$i){
			$heightMap .= $heights[$i];
		}

		return implode("", $ids)
			. implode("", $data)
			. implode("", $skyLight)
			. str_repeat("\x00", 256 * (self::HEIGHT >> 1)) //block light
			. $heightMap
			. str_repeat(pack("N", (self::BIOME_PLAINS << 24) | self::PLAINS_COLOR), 256)
			. pack("V", 0); //no extra block data, followed by no block entities
	}
}
