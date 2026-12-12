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

namespace Nicholass003\LittleBrother\Protocol\Translator\Runtime;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\PlayerListEntry;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Packet\PlayerListPacket;
use function array_map;
use function assert;

class PlayerListTranslationHandler extends SkinTranslationHandler{

	public function translate(int $protocol, Packet $packet, bool $inbound) : void{
		assert($packet instanceof PlayerListPacket);
		if($inbound){
			return;
		}

		$packet->entries = array_map(fn(PlayerListEntry $entry) : PlayerListEntry => $entry->skinData === null ? $entry : new PlayerListEntry(
			uuid: $entry->uuid,
			actorUniqueId: $entry->actorUniqueId,
			username: $entry->username,
			xboxUserId: $entry->xboxUserId,
			platformChatId: $entry->platformChatId,
			buildPlatform: $entry->buildPlatform,
			skinData: $this->translateSkin($entry->skinData, $protocol),
			isTeacher: $entry->isTeacher,
			isHost: $entry->isHost,
			isSubClient: $entry->isSubClient,
			color: $entry->color,
			skinVerified: $entry->skinVerified,
			type: $entry->type,
			playFabId: $entry->playFabId
		), $packet->entries);
	}
}