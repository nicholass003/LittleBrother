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

use pocketmine\block\RuntimeBlockStateRegistry;
use pocketmine\nbt\tag\Tag;
use pocketmine\world\format\io\GlobalBlockStateHandlers;
use function preg_match;
use function preg_replace;
use function str_replace;

final class BlockMapper{
	public const LEGACY_IDS = [
		1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 24, 25, 26, 27, 28,
		30, 31, 32, 35, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 56, 57, 58, 59,
		60, 61, 62, 63, 64, 65, 66, 67, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77, 78, 79, 80, 81, 82, 83, 85, 86,
		87, 88, 89, 91, 92, 96, 98, 101, 102, 103, 104, 105, 106, 107, 108, 109, 110, 111, 112, 113, 114, 116,
		117, 120, 121, 122, 123, 126, 127, 128, 129, 131, 132, 133, 134, 135, 136, 139, 140, 141, 142, 143, 145,
		146, 147, 148, 151, 152, 155, 156, 157, 158, 159, 161, 162, 163, 164, 167, 170, 171, 172, 173, 174, 175,
		183, 184, 185, 186, 187, 198, 243, 244, 245, 246
	];

	public const AIR = 0;
	private const STONE = 1 << 4;

	private const NEW_WOOD = "(?:cherry|mangrove|bamboo|bamboo_mosaic|crimson|warped|pale_oak)";

	private const SUBSTITUTES = [
		'/^deepslate_(\w+_ore)$/' => '$1',
		'/^lit_deepslate_redstone_ore$/' => 'lit_redstone_ore',
		'/_double_slab$/' => 'smooth_stone_double_slab',
		'/^' . self::NEW_WOOD . '_stairs$/' => 'oak_stairs',
		'/_stairs$/' => 'stone_stairs',
		'/^' . self::NEW_WOOD . '_slab$/' => 'oak_slab',
		'/_slab$/' => 'smooth_stone_slab',
		'/_planks$/' => 'oak_planks',
		'/_(?:log|wood|stem|hyphae)$/' => 'oak_log',
		'/_leaves$/' => 'oak_leaves',
		'/_fence_gate$/' => 'fence_gate',
		'/_fence$/' => 'oak_fence',
		'/_trapdoor$/' => 'trapdoor',
		'/_door$/' => 'wooden_door',
		'/_wall$/' => 'cobblestone_wall',
		'/_glass_pane$/' => 'glass_pane',
		'/_glass$/' => 'glass',
		'/_concrete_powder$/' => 'sand',
		'/_glazed_terracotta$/' => 'hardened_clay',
		'/^(\w+)_concrete$/' => '$1_terracotta'
	];

	/** @var array<string, array{int, array<string, string>}[]> block name => [mapped, properties][] */
	private array $variants = [];

	/** @var array<int, int> state ID of the server => mapped block */
	private array $cache = [];

	public function __construct(){
		$upgrader = GlobalBlockStateHandlers::getUpgrader();
		foreach(self::LEGACY_IDS as $id){
			for($meta = 0; $meta < 16; ++$meta){
				try{
					$data = $upgrader->upgradeIntIdMeta($id, $meta);
				}catch(\Throwable){
					continue;
				}
				$this->variants[$data->getName()][] = [($id << 4) | $meta, $this->properties($data->getStates())];
			}
		}
	}

	public function map(int $stateId) : int{
		return $this->cache[$stateId] ??= $this->find($stateId);
	}

	private function find(int $stateId) : int{
		try{
			$data = GlobalBlockStateHandlers::getSerializer()->serialize($stateId);
		}catch(\Throwable){
			return self::STONE;
		}
		$name = $data->getName();
		if($name === "minecraft:air"){
			return self::AIR;
		}
		$properties = $this->properties($data->getStates());
		$mapped = $this->closest($name, $properties) ?? $this->closest($this->substitute($name), $properties);
		//plants and other small things disappear rather than turning into a wall
		return $mapped ?? (RuntimeBlockStateRegistry::getInstance()->fromStateId($stateId)->isSolid() ? self::STONE : self::AIR);
	}

	private function substitute(string $name) : string{
		$short = preg_replace('/^minecraft:/', "", $name) ?? $name;
		foreach(self::SUBSTITUTES as $pattern => $replacement){
			if(preg_match($pattern, $short, $matches) === 1){
				return "minecraft:" . str_replace('$1', $matches[1] ?? "", $replacement);
			}
		}
		return $name;
	}

	/** @param array<string, string> $properties */
	private function closest(string $name, array $properties) : ?int{
		$best = null;
		$bestScore = -1;
		foreach($this->variants[$name] ?? [] as [$mapped, $candidate]){
			$score = 0;
			foreach($candidate as $key => $value){
				if(($properties[$key] ?? null) === $value){
					++$score;
				}
			}
			if($score > $bestScore){
				$best = $mapped;
				$bestScore = $score;
			}
		}
		return $best;
	}

	/**
	 * @param Tag[] $states
	 * @return array<string, string>
	 */
	private function properties(array $states) : array{
		$properties = [];
		foreach($states as $key => $tag){
			$properties[$key] = (string) $tag->getValue();
		}
		return $properties;
	}
}
