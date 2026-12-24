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

namespace Nicholass003\LittleBrother\Protocol\Network;

use raklib\server\ProtocolAcceptor;
use function in_array;

final class MultiProtocolAcceptor implements ProtocolAcceptor{

	/** @param list<int> $olderVersions */
	public function __construct(
		private int $primaryVersion,
		private array $olderVersions
	){}

	public function accepts(int $protocolVersion) : bool{
		return $protocolVersion === $this->primaryVersion || in_array($protocolVersion, $this->olderVersions, true);
	}

	public function getPrimaryVersion() : int{
		return $this->primaryVersion;
	}
}
