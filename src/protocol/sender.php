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

use Nicholass003\LittleBrother\LittleBrother;
use Nicholass003\LittleBrother\Protocol\Encryption\EncryptionInjector;
use Nicholass003\LittleBrother\Protocol\Translator\PacketBatchTranslator;
use Nicholass003\LittleBrother\Utils\Debugger;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\PacketSender as PacketSenderInterface;
use function strlen;

class PacketSender implements PacketSenderInterface{

	public function __construct(
		private PacketSenderInterface $inner,
		private NetworkSession $session,
		private PacketBatchTranslator $translator,
		private int $protocol
	){}

	public function send(string $payload, bool $immediate, ?int $receiptId) : void{
		Debugger::log("PacketSender::send - Batch length: " . strlen($payload));

		$mc = LittleBrother::getInstance()->getProtocolStorage()->getMinecraftVersion($this->session);

		if(!$this->isCompressionEnabled()){
			$payload = $this->translator->translateUncompressed($this->protocol, $payload, false, $mc);
		}

		if(!$this->hasCipher() && $this->isCompressionEnabled()){
			// no cipher yet (NetherNet never gets one, RakNet only after the handshake), the payload is already built
			EncryptionInjector::injectTranslatorOnly($this->session, $this->translator, $this->protocol, $mc);
			$payload = $this->translator->translate($this->protocol, $payload, false, $mc);
		}elseif($this->hasCipher() && !EncryptionInjector::isHooked($this->session)){
			// PocketMine replaced our context when it enabled encryption
			Debugger::log("PacketSender::send - Injecting encryption interceptor");
			EncryptionInjector::inject($this->session, $this->translator, $this->protocol, $mc);
		}

		Debugger::log("PacketSender::send - Intercepted: " . (EncryptionInjector::isHooked($this->session) ? "YES" : "NO"));

		if($payload === ""){
			return; //no packet of the batch exists in the client's protocol
		}

		$this->inner->send($payload, $immediate, $receiptId);
	}

	public function close(string $reason = "unknown reason") : void{
		$this->inner->close($reason);
	}

	private function isCompressionEnabled() : bool{
		static $prop = null;

		if($prop === null){
			$prop = new \ReflectionProperty(NetworkSession::class, "enableCompression");
		}

		return (bool) $prop->getValue($this->session);
	}

	private function hasCipher() : bool{
		static $prop = null;

		if($prop === null){
			$prop = new \ReflectionProperty(NetworkSession::class, "cipher");
		}

		return $prop->getValue($this->session) !== null;
	}
}
