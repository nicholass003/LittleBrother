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

namespace Nicholass003\LittleBrother\Auth\Xbox;

final class LoginApplication{
	private const MINECRAFT = "0000000048183522";

	private function __construct(
		public readonly string $clientId,
		public readonly string $codeUrl,
		public readonly string $tokenUrl,
		public readonly string $scope,
		public readonly string $ticketPrefix
	){}

	public static function fromClientId(string $clientId) : self{
		return $clientId === "" ?
			new self(self::MINECRAFT, "https://login.live.com/oauth20_connect.srf", "https://login.live.com/oauth20_token.srf", "service::user.auth.xboxlive.com::MBI_SSL", "t=") :
			new self($clientId, "https://login.microsoftonline.com/consumers/oauth2/v2.0/devicecode", "https://login.microsoftonline.com/consumers/oauth2/v2.0/token", "XboxLive.signin", "d=");
	}
}
