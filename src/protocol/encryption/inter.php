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

use Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Protocol\Transition\TransitionContext;
use Nicholass003\LittleBrother\Protocol\Translator\PacketBatchTranslator;
use Nicholass003\LittleBrother\Utils\Debugger;
use pocketmine\network\mcpe\encryption\EncryptionContext;
use pocketmine\network\mcpe\NetworkSession;
use function ord;
use function strlen;

class InterceptEncryptionContext extends EncryptionContext{

	private PacketBatchTranslator $translator;
	private int $protocol;
	private ?MinecraftVersionNetwork $mc;

	public function __construct(
		EncryptionContext $original,
		PacketBatchTranslator $translator,
		int $protocol,
		?MinecraftVersionNetwork $mc
	){
		$this->translator = $translator;
		$this->protocol = $protocol;
		$this->mc = $mc;

		$ref = new \ReflectionClass(EncryptionContext::class);

		foreach([
			"key",
			"decryptCipher",
			"decryptCounter",
			"encryptCipher",
			"encryptCounter"
		] as $propName){
			$prop = $ref->getProperty($propName);
			$prop->setAccessible(true);
			$prop->setValue($this, $prop->getValue($original));
		}
	}

	public function decrypt(string $payload) : string{
		Debugger::log("DECRYPT INTERCEPT - Before decrypt: " . strlen($payload) . " bytes");

		$plaintext = parent::decrypt($payload);

		Debugger::log("After decrypt: " . strlen($plaintext) . " bytes, first byte: " . (isset($plaintext[0]) ? ord($plaintext[0]) : 'none'));

		$translated = $this->translator->translate($this->protocol, $plaintext, true, $this->mc);

		Debugger::log("After translate: " . strlen($translated) . " bytes");
		return $translated;
	}

	public function encrypt(string $payload) : string{
		Debugger::log("ENCRYPT INTERCEPT - Before translate: " . strlen($payload) . " bytes");

		$translated = $this->translator->translate($this->protocol, $payload, false, $this->mc);

		Debugger::log("After translate: " . strlen($translated) . " bytes");

		if($translated === ""){
			return ""; //PacketSender skips it, so the encryption counter must not advance
		}

		$encrypted = parent::encrypt($translated);

		Debugger::log("After encrypt: " . strlen($encrypted) . " bytes");
		return $encrypted;
	}
}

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
