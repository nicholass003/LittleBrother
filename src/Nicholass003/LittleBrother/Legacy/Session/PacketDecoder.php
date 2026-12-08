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

namespace Nicholass003\LittleBrother\Legacy\Session;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Axiom;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\LegacyFraming;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\BatchPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Version\ProtocolVersion;
use function str_starts_with;
use function strlen;
use function substr;
use function zlib_decode;

final class PacketDecoder{
	//a login with its skin is about 17 KB
	private const MAX_PAYLOAD_SIZE = 64 * 1024;
	private const MAX_BATCH_SIZE = 1024 * 1024;
	private const BATCH_HEADER = "\x8e\x92";
	private const BATCH_DATA_OFFSET = 6;

	/** @return Packet[] */
	public function decode(string $payload) : array{
		if(strlen($payload) > self::MAX_PAYLOAD_SIZE){
			throw new \UnexpectedValueException("Packet of " . strlen($payload) . " bytes is too large");
		}
		//the sender is anonymous, so the batch is limited far below what the codec allows
		if(str_starts_with($payload, self::BATCH_HEADER) && @zlib_decode(substr($payload, self::BATCH_DATA_OFFSET), self::MAX_BATCH_SIZE) === false){
			throw new \UnexpectedValueException("Batch is invalid or too large");
		}
		$packet = LegacyFraming::decode($payload, Axiom::for(ProtocolVersion::v45->value));
		return $packet instanceof BatchPacket ? $packet->packets : [$packet];
	}
}