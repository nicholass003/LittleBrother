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
namespace Nicholass003\LittleBrother\Convert;

use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use pocketmine\data\bedrock\BiomeIds;
use pocketmine\utils\Filesystem;
use function array_fill_keys;
use function array_key_exists;
use function is_array;
use function is_file;
use function json_decode;
use const JSON_THROW_ON_ERROR;

final class BiomeTranslator{

	/** @var array<int, array<int, true>|null> */
	private array $knownIds = [];

	/** @var array<int, string|null> */
	private array $definitions = [];

	public function __construct(
		private BedrockDataManager $dataManager
	){}

	public function serverToClient(int $protocol, int $biomeId) : int{
		$known = $this->getKnownIds($protocol);
		return $known === null || isset($known[$biomeId]) ? $biomeId : BiomeIds::OCEAN;
	}

	public function hasBiomeList(int $protocol) : bool{
		return $this->getKnownIds($protocol) !== null;
	}

	/** @return array<int, true>|null */
	private function getKnownIds(int $protocol) : ?array{
		$protocol = ProtocolVersion::PARENT_PROTOCOLS[$protocol] ?? $protocol;
		if(array_key_exists($protocol, $this->knownIds)){
			return $this->knownIds[$protocol];
		}
		$file = $this->dataManager->has($protocol) ? $this->dataManager->get($protocol)->biomeIdMap() : "";
		if(!is_file($file)){
			return $this->knownIds[$protocol] = null;
		}
		$ids = json_decode(Filesystem::fileGetContents($file), true, flags: JSON_THROW_ON_ERROR);
		if(!is_array($ids)){
			throw new \RuntimeException("Invalid biome list $file");
		}
		return $this->knownIds[$protocol] = array_fill_keys($ids, true);
	}

	public function getDefinitionsNbt(int $protocol) : ?string{
		$protocol = ProtocolVersion::PARENT_PROTOCOLS[$protocol] ?? $protocol;
		if(!array_key_exists($protocol, $this->definitions)){
			$file = $this->dataManager->has($protocol) ? $this->dataManager->get($protocol)->biomeDefinitions() : "";
			$this->definitions[$protocol] = is_file($file) ? Filesystem::fileGetContents($file) : null;
		}
		return $this->definitions[$protocol];
	}
}
