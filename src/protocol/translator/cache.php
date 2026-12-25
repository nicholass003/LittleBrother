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
namespace Nicholass003\LittleBrother\Protocol\Translator;

use function ceil;
use function strlen;

final class BatchCache{

	private const ENTRY_OVERHEAD = 128;
	//PHP allocates larger strings in whole pages
	private const STRING_HEADER = 25;
	private const LARGE_STRING = 3072 - self::STRING_HEADER;
	private const PAGE = 4096;

	/** @var array<string, string> */
	private array $current = [];

	/** @var array<string, string> */
	private array $previous = [];

	private int $currentSize = 0;

	public function __construct(
		private int $maxBytes
	){}

	public function get(string $key) : ?string{
		if(isset($this->current[$key])){
			return $this->current[$key];
		}
		$batch = $this->previous[$key] ?? null;
		if($batch !== null){
			unset($this->previous[$key]);
			$this->set($key, $batch);
		}
		return $batch;
	}

	public function set(string $key, string $batch) : void{
		$length = strlen($batch);
		$size = self::ENTRY_OVERHEAD + ($length > self::LARGE_STRING ? (int) ceil(($length + self::STRING_HEADER) / self::PAGE) * self::PAGE : $length);
		if($size > $this->maxBytes / 2){
			return;
		}
		if($this->currentSize + $size > $this->maxBytes / 2){
			$this->previous = $this->current;
			$this->current = [];
			$this->currentSize = 0;
		}
		$this->current[$key] = $batch;
		$this->currentSize += $size;
	}

	public function clear() : void{
		$this->current = $this->previous = [];
		$this->currentSize = 0;
	}
}
