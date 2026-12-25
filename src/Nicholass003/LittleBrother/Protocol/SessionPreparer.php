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

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\LoginPacket;
use Nicholass003\LittleBrother\Protocol\Encryption\EncryptionInjector;
use Nicholass003\LittleBrother\Protocol\Transition\TransitionTranslator;
use Nicholass003\LittleBrother\Protocol\Translator\PacketBatchTranslator;
use Nicholass003\LittleBrother\Protocol\Translator\ZlibHeader;
use pmmp\encoding\BE;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\DataDecodeException;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\compression\DecompressionException;
use pocketmine\network\mcpe\compression\ZlibCompressor;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\PacketDecodeException;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\protocol\serializer\PacketBatch;
use function in_array;
use function str_starts_with;

final class SessionPreparer{
	private const NETWORK_SETTINGS_REQUEST = "\x06\xc1\x01";

	public function __construct(
		private ProtocolStorage $storage,
		private PacketBatchTranslator $translator
	){}

	public function begin(NetworkSession $session, int $protocol) : void{
		$this->storage->set($session, $protocol);
		if($protocol === ProtocolInfo::CURRENT_PROTOCOL){
			return;
		}
		$senderProp = new \ReflectionProperty(NetworkSession::class, "sender");
		$senderProp->setValue($session, new PacketSender($senderProp->getValue($session), $session, $this->translator, $protocol));
	}

	public function prepare(NetworkSession $session, string $payload) : void{
		$protocol = $this->storage->get($session);
		if($protocol === null){
			$protocol = $this->readFirstLogin($payload);
			if($protocol === null){
				return;
			}
			$this->begin($session, $protocol);
			//these clients do not ask for the network settings, their login is compressed already
			(new \ReflectionMethod(NetworkSession::class, "onSessionStartSuccess"))->invoke($session);
		}
		if($protocol === ProtocolInfo::CURRENT_PROTOCOL){
			return;
		}

		$mc = $this->storage->getMinecraftVersion($session);
		if((new \ReflectionProperty(NetworkSession::class, "cipher"))->getValue($session) !== null){
			EncryptionInjector::inject($session, $this->translator, $protocol, $mc);
		}elseif($protocol < ProtocolVersion::COMPRESSION_ID && (new \ReflectionProperty(NetworkSession::class, "enableCompression"))->getValue($session) === true){
			EncryptionInjector::injectTranslatorOnly($session, $this->translator, $protocol, $mc);
		}
	}

	private function readTransitionLogin(string $payload) : ?int{
		foreach([ProtocolVersion::BE_1_0_7, ProtocolVersion::BE_0_15_10] as $format){
			$login = TransitionTranslator::decode($format, $payload, [LoginPacket::ID])[0] ?? null;
			if($login instanceof LoginPacket && $login->protocol < ProtocolVersion::EVERYTHING_BATCHED && in_array($login->protocol, ProtocolVersion::SUPPORTED_PROTOCOLS, true)){
				return $login->protocol;
			}
		}
		return null;
	}

	private function readFirstLogin(string $payload) : ?int{
		if($payload === "" || str_starts_with($payload, self::NETWORK_SETTINGS_REQUEST)){
			return null;
		}
		try{
			$transitionProtocol = $this->readTransitionLogin($payload);
			if($transitionProtocol !== null){
				return $transitionProtocol;
			}
			$deflated = ZlibHeader::isPresent($payload) ? ZlibHeader::remove($payload) : $payload;
			foreach(PacketBatch::decodeRaw(new ByteBufferReader(ZlibCompressor::getInstance()->decompress($deflated))) as $buffer){
				$reader = new ByteBufferReader($buffer);
				if((VarInt::readUnsignedInt($reader) & DataPacket::PID_MASK) !== ProtocolInfo::LOGIN_PACKET){
					return null;
				}
				$protocol = BE::readUnsignedInt($reader);
				if($protocol === 0){ //two sub client ids come first
					$protocol = BE::readUnsignedShort($reader);
				}
				return $protocol < ProtocolVersion::NETWORK_SETTINGS && in_array($protocol, ProtocolVersion::SUPPORTED_PROTOCOLS, true) ? $protocol : null;
			}
		}catch(DecompressionException | DataDecodeException | PacketDecodeException){
			//PocketMine refuses it
		}
		return null;
	}
}