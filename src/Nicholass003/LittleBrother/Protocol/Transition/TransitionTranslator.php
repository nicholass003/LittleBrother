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

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Axiom;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\TransitionFraming;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition;
use Nicholass003\LittleBrother\Convert\Item\ItemTableManager;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Protocol\Translator\PacketBatchTranslator;
use Nicholass003\LittleBrother\Protocol\Translator\PacketTranslator;
use Nicholass003\LittleBrother\Utils\Debugger;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\compression\ZlibCompressor;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\protocol\serializer\PacketBatch;
use pocketmine\network\mcpe\protocol\types\CompressionAlgorithm;
use function array_slice;
use function chr;
use function in_array;
use function ord;
use function sprintf;
use function substr;

final class TransitionTranslator{

	private OutboundConverter $outbound;
	private InboundConverter $inbound;

	public function __construct(
		private PacketTranslator $translator,
		ItemTableManager $itemTables
	){
		$this->outbound = new OutboundConverter($itemTables);
		$this->inbound = new InboundConverter();
	}

	public function translateOutbound(TransitionSession $session, string $payload) : string{
		$source = Axiom::for(ProtocolInfo::CURRENT_PROTOCOL);
		$target = Axiom::for($session->protocol);
		$batch = new Transition\BatchPacket();
		foreach(PacketBatch::decodeRaw(new ByteBufferReader(self::decompress($payload))) as $buffer){
			$reader = new ByteBufferReader($buffer);
			$packetId = VarInt::readUnsignedInt($reader) & DataPacket::PID_MASK;
			$codec = $source->get($packetId);
			if($codec === null || !$this->outbound->supports($packetId)){
				continue;
			}
			try{
				$packet = $codec->decode($reader, $source->getCodecType());
				$this->translator->handle($session->protocol, $packet, false);
				foreach($this->outbound->convert($session, $packet) as $converted){
					if($target->get($converted::ID) !== null){
						$batch->payloads[] = TransitionFraming::encodeBuffer($converted, $target);
					}
				}
			}catch(\Throwable $e){
				self::logFailure("Outbound", $session, $packetId, $e);
			}
		}
		return $batch->payloads !== [] ? substr(TransitionFraming::encode($batch, $target), 1) : "";
	}

	public function translateInbound(TransitionSession $session, string $payload) : string{
		$target = Axiom::for(ProtocolInfo::CURRENT_PROTOCOL);
		$buffers = [];
		foreach(self::decode($session->protocol, $payload, $this->inbound->getPacketIds()) as $received){
			try{
				foreach($this->inbound->convert($session, $received) as $packet){
					$this->translator->handle($session->protocol, $packet, true);
					$buffers[] = self::encode($packet, $target);
				}
			}catch(\Throwable $e){
				self::logFailure("Inbound", $session, $received::ID, $e);
			}
		}
		$writer = new ByteBufferWriter();
		PacketBatch::encodeRaw($writer, $buffers);
		return chr(CompressionAlgorithm::NONE->value) . $writer->getData();
	}

	/**
	 * @param list<int> $packetIds
	 * @return list<Packet\Packet>
	 */
	public static function decode(int $protocol, string $payload, array $packetIds) : array{
		$source = Axiom::for($protocol);
		//other packets are not even decoded, a client could send one that needs a lot of memory
		//the packet id of a batch was removed as the one of RakNet
		$packet = self::decodeBuffer($protocol < ProtocolVersion::EVERYTHING_BATCHED ? $payload : chr(TransitionFraming::PREFIX) . $payload, $source, [Transition\BatchPacket::ID, ...$packetIds]);
		if(!$packet instanceof Transition\BatchPacket){
			return $packet !== null ? [$packet] : [];
		}
		$packets = [];
		foreach(array_slice($packet->payloads, 0, PacketBatchTranslator::MAX_INBOUND_PACKETS) as $buffer){
			$decoded = self::decodeBuffer($buffer, $source, $packetIds);
			if($decoded !== null){
				$packets[] = $decoded;
			}
		}
		return $packets;
	}

	/** @param list<int> $packetIds */
	private static function decodeBuffer(string $buffer, CodecBuilder $builder, array $packetIds) : ?Packet\Packet{
		if($buffer === ""){
			return null;
		}
		$packetId = $builder->fromWireId(ord($buffer[0]));
		$codec = $packetId !== null && in_array($packetId, $packetIds, true) ? $builder->get($packetId) : null;
		if($codec === null){
			return null;
		}
		try{
			return $codec->decode(new ByteBufferReader(substr($buffer, 1)), $builder->getCodecType());
		}catch(\Exception | \ValueError $e){
			Debugger::debug(sprintf("Packet 0x%02x could not be decoded: %s", $packetId, $e->getMessage()));
			return null;
		}
	}

	private static function encode(Packet\Packet $packet, CodecBuilder $builder) : string{
		$codec = $builder->get($packet::ID) ?? throw new \InvalidArgumentException("No codec for " . $packet::class);
		$writer = new ByteBufferWriter();
		VarInt::writeUnsignedInt($writer, $packet::ID);
		$codec->encode($writer, $packet, $builder->getCodecType());
		return $writer->getData();
	}

	private static function decompress(string $payload) : string{
		$data = substr($payload, 1);
		return ord($payload[0]) === CompressionAlgorithm::NONE->value ? $data : ZlibCompressor::getInstance()->decompress($data);
	}

	private static function logFailure(string $direction, TransitionSession $session, int $packetId, \Throwable $e) : void{
		Debugger::debug(sprintf("[ERROR] %s conversion of packet 0x%02x failed (protocol %d): %s in %s:%d", $direction, $packetId, $session->protocol, $e->getMessage(), $e->getFile(), $e->getLine()));
	}
}