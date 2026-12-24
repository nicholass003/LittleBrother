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

namespace Nicholass003\LittleBrother\Auth;

use Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use pocketmine\player\PlayerInfo;

final class AuthResult{

	public function __construct(
		public readonly PlayerInfo $playerInfo,
		public readonly array $clientData,
		public readonly string $token,
		public readonly string $clientDataJwt,
		public readonly string $clientPublicKey,
		public readonly ?string $keyId,
		public readonly ?MinecraftVersionNetwork $minecraftVersion,
		/** @var list<string>|null */
		public readonly ?array $legacyChain = null
	){}
}
