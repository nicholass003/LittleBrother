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

final class ShiftedIds{
	public const ADDED = 1;
	public const REMOVED = -1;
	public const REPLACED = 0;

	//both lists start with the newest protocol
	/**
	 * @param list<array{int, int, self::*}> $changes
	 * @param array<int, int>                $lastIds
	 */
	public function __construct(
		private array $changes,
		private array $lastIds = []
	){}

	public function serverToClient(int $protocol, int $id) : ?int{
		foreach($this->changes as [$changedIn, $changedId, $change]){
			if($protocol >= $changedIn){
				break;
			}
			if($change === self::REMOVED){
				$id += $id >= $changedId ? 1 : 0;
			}elseif($id === $changedId){
				return null;
			}elseif($id > $changedId){
				$id -= $change;
			}
		}
		foreach($this->lastIds as $firstProtocol => $lastId){
			if($protocol >= $firstProtocol){
				return $id <= $lastId ? $id : null;
			}
		}
		return $id;
	}
}
