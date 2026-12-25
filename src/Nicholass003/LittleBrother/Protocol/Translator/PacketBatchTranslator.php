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

namespace Nicholass003\LittleBrother\Protocol\Translator;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\Protocol\Encryption\TranslatingContext;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Protocol\Transition\TransitionContext;
use Nicholass003\LittleBrother\Protocol\Transition\TransitionTranslator;
use Nicholass003\LittleBrother\Utils\Debugger;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\compression\Compressor;
use pocketmine\network\mcpe\compression\ZlibCompressor;
use pocketmine\network\mcpe\encryption\EncryptionContext;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\protocol\serializer\PacketBatch;
use pocketmine\network\mcpe\protocol\types\CompressionAlgorithm;
use function chr;
use function hash;
use function ord;
use function strlen;
use function substr;

class PacketBatchTranslator{
	//PocketMine disconnects a client that sends this many at once
	public const MAX_INBOUND_PACKETS = 300;

	private const CHUNK_CACHE_BYTES = 16 * 1024 * 1024;
	private const BROADCAST_CACHE_BYTES = 1024 * 1024;

	private Compressor $compressor;

	private BatchCache $chunks;

	private BatchCache $broadcasts;

	private bool $bypassTranslation = false;

	public function __construct(
		private PacketTranslator $translator,
		private TransitionTranslator $transitionTranslator
	){
		$this->compressor = ZlibCompressor::getInstance();
		$this->chunks = new BatchCache(self::CHUNK_CACHE_BYTES);
		$this->broadcasts = new BatchCache(self::BROADCAST_CACHE_BYTES);
	}

	public function createContext(int $protocol, ?MinecraftVersionNetwork $mc) : EncryptionContext{
		return $protocol < ProtocolVersion::CURRENT_PACKETS ?
			new TransitionContext($this->transitionTranslator, $protocol) :
			new TranslatingContext($this, $protocol, $mc);
	}

	public function clearCache() : void{
		$this->chunks->clear();
		$this->broadcasts->clear();
	}

	/**
	 * Returns an empty string when no packet of an outbound batch is left, nothing may be sent then.
	 */
	public function translate(int $protocol, string $payload, bool $inbound = false, ?MinecraftVersionNetwork $mc = null) : string{
		if(strlen($payload) <= 1 || $this->bypassTranslation){
			return $payload;
		}

		$key = null;
		if(!$inbound && ord($payload[0]) === CompressionAlgorithm::ZLIB->value){
			$key = $protocol . "|" . ($mc?->__toString() ?? "*") . "|" . hash("xxh128", $payload, true);
			$cached = $this->chunks->get($key) ?? $this->broadcasts->get($key);
			if($cached !== null){
				return $cached;
			}
		}

		$hasCompressionId = !$inbound || $protocol >= ProtocolVersion::COMPRESSION_ID;
		$compressionId = $hasCompressionId ? ord($payload[0]) : CompressionAlgorithm::ZLIB->value;
		Debugger::log("PacketBatchTranslator - Compression ID: $compressionId");

		$compressed = $hasCompressionId ? substr($payload, 1) : $payload;

		try{
			if($compressionId === CompressionAlgorithm::ZLIB->value){
				$decompressed = $this->compressor->decompress($inbound && $protocol < ProtocolVersion::RAW_DEFLATE ? ZlibHeader::remove($compressed) : $compressed);
			}else{
				$decompressed = $compressed;
			}
		}catch(\Throwable $e){
			Debugger::log("Failed to decompress: " . $e->getMessage());
			return $payload;
		}

		$translated = $this->translateBatch($protocol, $decompressed, $inbound, $mc);
		if($translated === "" && !$inbound){
			return "";
		}

		try{
			if(!$inbound && $protocol < ProtocolVersion::COMPRESSION_ID){
				$deflated = $this->compressor->compress($translated); //these clients expect every batch to be compressed
				$result = $protocol < ProtocolVersion::RAW_DEFLATE ? ZlibHeader::add($deflated, $translated) : $deflated;
			}elseif($compressionId === CompressionAlgorithm::ZLIB->value){
				$result = chr($compressionId) . $this->compressor->compress($translated);
			}else{
				$result = chr($compressionId) . $translated;
			}
		}catch(\Throwable $e){
			Debugger::log("Failed to recompress: " . $e->getMessage());
			return $payload;
		}

		if($key !== null){
			($this->isChunk($decompressed) ? $this->chunks : $this->broadcasts)->set($key, $result);
		}
		return $result;
	}

	private function isChunk(string $batch) : bool{
		$reader = new ByteBufferReader($batch);
		VarInt::readUnsignedInt($reader);
		return (VarInt::readUnsignedInt($reader) & DataPacket::PID_MASK) === ProtocolInfo::LEVEL_CHUNK_PACKET;
	}

	/**
	 * Translates a batch sent before compression is negotiated (no compression id byte), e.g. NetworkSettings.
	 */
	public function translateUncompressed(int $protocol, string $payload, bool $inbound = false, ?MinecraftVersionNetwork $mc = null) : string{
		if($payload === "" || $this->bypassTranslation){
			return $payload;
		}
		return $this->translateBatch($protocol, $payload, $inbound, $mc);
	}

	public function setBypass(bool $bypass) : void{
		$this->bypassTranslation = $bypass;
	}

	private function translateBatch(int $protocol, string $data, bool $inbound, ?MinecraftVersionNetwork $mc) : string{
		$reader = new ByteBufferReader($data);

		try{
			$packets = [];
			$count = 0;

			foreach(PacketBatch::decodeRaw($reader) as $buffer){
				if($inbound && ++$count > self::MAX_INBOUND_PACKETS){
					break;
				}
				$packetReader = new ByteBufferReader($buffer);

				$header = VarInt::readUnsignedInt($packetReader);
				$packetId = $header & DataPacket::PID_MASK;

				Debugger::log("Trying To Translate Packet Id: " . $packetId, $packetId === ProtocolInfo::PLAYER_AUTH_INPUT_PACKET || $packetId === ProtocolInfo::LEVEL_CHUNK_PACKET);

				Debugger::log("Packet size before: " . strlen($buffer), $packetId === ProtocolInfo::PLAYER_AUTH_INPUT_PACKET || $packetId === ProtocolInfo::LEVEL_CHUNK_PACKET);
				Debugger::log("Direction: " . ($inbound ? "Client -> Server" : "Server -> Client"));

				$translated = $inbound ? $this->translator->translateInbound(
					$protocol,
					$buffer,
					$mc
				) : $this->translator->translateOutbound(
					$protocol,
					$buffer,
					$mc
				);

				if($translated === null){
					continue; //the other side would misread the bytes of a packet that was not translated
				}

				Debugger::log("Packet size after: " . strlen($translated), $packetId === ProtocolInfo::PLAYER_AUTH_INPUT_PACKET || $packetId === ProtocolInfo::LEVEL_CHUNK_PACKET);
				$packets[] = $translated;
			}

		}catch(\Throwable $e){
			Debugger::log("Failed to decode: " . $e->getMessage());
			return $inbound ? $data : "";
		}

		$writer = new ByteBufferWriter();
		PacketBatch::encodeRaw($writer, $packets);

		return $writer->getData();
	}
}