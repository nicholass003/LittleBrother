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

namespace Nicholass003\LittleBrother\Protocol\Encryption;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Protocol\Transition\TransitionContext;
use Nicholass003\LittleBrother\Protocol\Translator\PacketBatchTranslator;
use Nicholass003\LittleBrother\Utils\Debugger;
use pocketmine\network\mcpe\encryption\EncryptionContext;
use pocketmine\network\mcpe\NetworkSession;
use function ord;
use function strlen;































































/**
 * For transports without Minecraft-level encryption (NetherNet), where the session has no cipher and
 * the translator would otherwise never be hooked in. It only translates, it does not encrypt.
 */
class TranslatingContext extends EncryptionContext{

	public function __construct(
		private PacketBatchTranslator $translator,
		private int $protocol,
		private ?MinecraftVersionNetwork $mc
	){}

	public function decrypt(string $encrypted) : string{
		return $this->translator->translate($this->protocol, $encrypted, true, $this->mc);
	}

	public function encrypt(string $payload) : string{
		return $this->translator->translate($this->protocol, $payload, false, $this->mc);
	}
}