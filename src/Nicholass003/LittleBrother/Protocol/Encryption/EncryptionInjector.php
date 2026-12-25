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

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Protocol\Transition\TransitionContext;
use Nicholass003\LittleBrother\Protocol\Translator\PacketBatchTranslator;
use Nicholass003\LittleBrother\Utils\Debugger;
use pocketmine\network\mcpe\encryption\EncryptionContext;
use pocketmine\network\mcpe\NetworkSession;
use function ord;
use function strlen;




















































































class EncryptionInjector{

	public static function isHooked(NetworkSession $session) : bool{
		$cipher = (new \ReflectionProperty(NetworkSession::class, "cipher"))->getValue($session);
		return $cipher instanceof InterceptEncryptionContext || self::isTranslatorOnly($cipher);
	}

	private static function isTranslatorOnly(?EncryptionContext $cipher) : bool{
		return $cipher instanceof TranslatingContext || $cipher instanceof TransitionContext;
	}

	public static function injectTranslatorOnly(NetworkSession $session, PacketBatchTranslator $translator, int $protocol, ?MinecraftVersionNetwork $mc) : EncryptionContext{
		$cipherProp = new \ReflectionProperty(NetworkSession::class, "cipher");
		$cipher = $cipherProp->getValue($session);
		if(!$cipher instanceof EncryptionContext){
			$cipher = $translator->createContext($protocol, $mc);
			$cipherProp->setValue($session, $cipher);
		}
		return $cipher;
	}

	public static function inject(NetworkSession $session, PacketBatchTranslator $translator, int $protocol, ?MinecraftVersionNetwork $mc) : void{
		$cipherProp = new \ReflectionProperty(NetworkSession::class, "cipher");
		$cipher = $cipherProp->getValue($session);

		if(!$cipher instanceof EncryptionContext){
			Debugger::log("EncryptionInjector - No cipher found");
			return;
		}

		if($cipher instanceof InterceptEncryptionContext || self::isTranslatorOnly($cipher)){
			Debugger::log("EncryptionInjector - Cipher already hooked, skipping");
			return;
		}

		Debugger::log("EncryptionInjector - Injecting interceptor");

		if($protocol < ProtocolVersion::GCM_ENCRYPTION){
			//nothing was encrypted with it yet
			$cipher = EncryptionContext::cfb8((new \ReflectionProperty(EncryptionContext::class, "key"))->getValue($cipher));
		}

		$cipherProp->setValue($session, new InterceptEncryptionContext($cipher, $translator, $protocol, $mc));
	}
}