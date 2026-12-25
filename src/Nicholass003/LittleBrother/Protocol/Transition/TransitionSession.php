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

namespace Nicholass003\LittleBrother\Protocol\Transition;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\ContainerOpenPacket;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;

final class TransitionSession{
	private const OLDEST_OWN_ACTOR_ID = 0;

	public int $ownActorId = 0;
	public ?Vec3 $spawnPosition = null;
	public int $hotbarSlot = 0;
	public int $craftingWindowId = -1;
	public ?ContainerOpenPacket $pendingWindow = null;

	public function __construct(
		public readonly int $protocol
	){}

	public function actorIdToClient(int $id) : int{
		return $id === $this->ownActorId && $this->protocol < ProtocolVersion::OWN_ACTOR_ID ? self::OLDEST_OWN_ACTOR_ID : $id;
	}

	public function actorIdToServer(int $id) : int{
		return $id === self::OLDEST_OWN_ACTOR_ID && $this->protocol < ProtocolVersion::OWN_ACTOR_ID ? $this->ownActorId : $id;
	}
}