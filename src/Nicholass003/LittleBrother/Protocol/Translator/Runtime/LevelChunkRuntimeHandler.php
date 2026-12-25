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

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\LevelChunkPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Convert\Block\ChunkTranslator;
use Nicholass003\LittleBrother\Convert\Block\FlatChunkConverter;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Protocol\Translator\RuntimePacketHandler;
use function assert;

final class LevelChunkRuntimeHandler implements RuntimePacketHandler{

	public function __construct(
		private ChunkTranslator $chunkTranslator,
		private FlatChunkConverter $flatChunkConverter
	){}

	public function translate(int $targetProtocol, Packet $packet, bool $inbound) : void{
		assert($packet instanceof LevelChunkPacket);
		if($inbound){
			//NOOP
		}else{
			if($targetProtocol < ProtocolVersion::NEGATIVE_CHUNK_HEIGHT){
				[$packet->payload, $packet->subChunkCount] = $this->flatChunkConverter->convert($targetProtocol, $packet->payload, $packet->subChunkCount, $packet->dimensionId);
			}
			$packet->payload = $this->chunkTranslator->translateChunkOutbound(
				$targetProtocol, $packet->payload, $packet->subChunkCount, $packet->dimensionId
			);
		}
	}
}