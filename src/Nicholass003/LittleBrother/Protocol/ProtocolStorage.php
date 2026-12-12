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

namespace Nicholass003\LittleBrother\Protocol;

use pocketmine\network\mcpe\NetworkSession;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use function count;

final class ProtocolStorage{

	/** @var \SplObjectStorage<NetworkSession, array{protocol: int, mc: ?MinecraftVersionNetwork}> */
	private \SplObjectStorage $data;

	public function __construct(){
		$this->data = new \SplObjectStorage();
	}

	public function set(NetworkSession $session, int $protocol, ?MinecraftVersionNetwork $mc = null) : void{
		$this->data[$session] = ['protocol' => $protocol, 'mc' => $mc];
	}

	public function get(NetworkSession $session) : ?int{
		return $this->getProtocol($session);
	}

	public function getProtocol(NetworkSession $session) : ?int{
		return $this->data[$session]['protocol'] ?? null;
	}

	public function getMinecraftVersion(NetworkSession $session) : ?MinecraftVersionNetwork{
		return $this->data[$session]['mc'] ?? null;
	}

	public function remove(NetworkSession $session) : void{
		if($this->data->contains($session)){
			$this->data->detach($session);
		}
	}

	public function has(NetworkSession $session) : bool{
		return $this->data->contains($session);
	}

	public function count() : int{
		return count($this->data);
	}
}