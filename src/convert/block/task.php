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

use pocketmine\scheduler\AsyncTask;
use function is_array;

final class LoadBlockTablesTask extends AsyncTask{

	private const TLS_KEY_ON_COMPLETION = "completion";

	/**
	 * @param \Closure(BlockTables|string) : void $onCompletion receives the error message on failure
	 */
	public function __construct(
		private string $cachePath,
		private string $serverVersion,
		private string $serverPalettePath,
		private int $protocol,
		private string $clientPalettePath,
		\Closure $onCompletion
	){
		$this->storeLocal(self::TLS_KEY_ON_COMPLETION, $onCompletion);
	}

	public function onRun() : void{
		try{
			$this->setResult(BlockTableLoader::load($this->cachePath, $this->serverVersion, $this->serverPalettePath, $this->protocol, $this->clientPalettePath));
		}catch(\Exception $e){
			$this->setResult($e->getMessage());
		}
	}

	public function onCompletion() : void{
		/** @var array{array<int, int|null>, array<int, int|null>}|string $result */
		$result = $this->getResult();
		($this->fetchLocal(self::TLS_KEY_ON_COMPLETION))(is_array($result) ? new BlockTables(...$result) : $result);
	}
}
