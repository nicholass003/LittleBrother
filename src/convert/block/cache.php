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

use pocketmine\utils\Filesystem;
use function file_exists;
use function hash;
use function igbinary_serialize;
use function igbinary_unserialize;
use function is_array;
use function is_dir;
use function mkdir;
use function strlen;
use function substr;

/**
 * Stores built block tables on disk, so they are only rebuilt when the block data changes.
 */
final class BlockTableCache{

	private const HASH_ALGORITHM = "xxh128";
	private const HASH_LENGTH = 32;

	public function __construct(
		private string $path
	){}

	/**
	 * @return array{array<int, int|null>, array<int, int|null>}|null null if missing, outdated or damaged
	 */
	public function load(int $protocol, string $key) : ?array{
		$file = $this->getFile($protocol);
		if(!file_exists($file)){
			return null;
		}
		try{
			$contents = Filesystem::fileGetContents($file);
		}catch(\RuntimeException){
			return null;
		}
		if(strlen($contents) <= self::HASH_LENGTH || substr($contents, 0, self::HASH_LENGTH) !== $this->sign($key, $payload = substr($contents, self::HASH_LENGTH))){
			return null;
		}
		$tables = igbinary_unserialize($payload);
		return is_array($tables) ? $tables : null;
	}

	/**
	 * @param array<int, int|null> $serverToClient
	 * @param array<int, int|null> $clientToServer
	 *
	 * @throws \RuntimeException if the file cannot be written
	 */
	public function save(int $protocol, string $key, array $serverToClient, array $clientToServer) : void{
		if(!is_dir($this->path) && !@mkdir($this->path, 0777, true) && !is_dir($this->path)){
			throw new \RuntimeException("Cannot create $this->path");
		}
		$payload = igbinary_serialize([$serverToClient, $clientToServer]);
		Filesystem::safeFilePutContents($this->getFile($protocol), $this->sign($key, $payload) . $payload);
	}

	private function sign(string $key, string $payload) : string{
		return hash(self::HASH_ALGORITHM, $key . $payload);
	}

	private function getFile(int $protocol) : string{
		return $this->path . "/" . $protocol . ".bin";
	}
}
