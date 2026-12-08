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

namespace Nicholass003\LittleBrother\Legacy\Action;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Legacy\TextPacket as LegacyTextPacket;
use Nicholass003\LittleBrother\Legacy\Session\Connection;
use pocketmine\network\mcpe\protocol\TextPacket;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use function array_filter;
use function array_map;
use function array_values;
use function count;
use function mb_check_encoding;
use function mb_strcut;
use function mb_strlen;
use function microtime;
use function preg_replace;
use function str_starts_with;
use function strlen;
use function trim;

final class Chat{
	private const MAX_INCOMING_LENGTH = 255;
	private const MAX_OUTGOING_BYTES = 4096;
	private const LIMIT = 5;
	private const WINDOW = 5.0;

	public function __construct(private Server $server){}

	public function allows(Connection $connection) : bool{
		$now = microtime(true);
		$connection->chatTimes = array_values(array_filter($connection->chatTimes, fn(float $time) => $time > $now - self::WINDOW));
		if(count($connection->chatTimes) >= self::LIMIT){
			return false;
		}
		$connection->chatTimes[] = $now;
		return true;
	}

	public function lineFromClient(LegacyTextPacket $packet) : ?string{
		$message = $packet->message;
		if($packet->type !== LegacyTextPacket::TYPE_CHAT || strlen($message) > self::MAX_INCOMING_LENGTH * 4 || !mb_check_encoding($message, 'UTF-8')){
			return null;
		}
		//one line only: Player::chat() treats every line on its own, including as a command
		$message = trim(preg_replace('/[\x00-\x1f\x7f]+/', " ", TextFormat::clean($message)) ?? "");
		return $message !== "" && mb_strlen($message, 'UTF-8') <= self::MAX_INCOMING_LENGTH ? $message : null;
	}

	public function isCommand(string $line) : bool{
		$seen = trim(TextFormat::clean($line, false));
		return str_starts_with($seen, "/") || str_starts_with($seen, "./");
	}

	public function notice(string $message) : LegacyTextPacket{
		return $this->create(LegacyTextPacket::TYPE_RAW, "", $message);
	}

	public function fromServer(TextPacket $packet) : ?LegacyTextPacket{
		return match($packet->type){
			TextPacket::TYPE_CHAT => $this->create(LegacyTextPacket::TYPE_CHAT, $packet->sourceName, $packet->message),
			TextPacket::TYPE_RAW, TextPacket::TYPE_SYSTEM, TextPacket::TYPE_WHISPER, TextPacket::TYPE_ANNOUNCEMENT => $this->create(LegacyTextPacket::TYPE_RAW, "", $packet->message),
			//translated here, a 0.14 client does not know the newer keys
			TextPacket::TYPE_TRANSLATION => $this->create(LegacyTextPacket::TYPE_RAW, "", $this->server->getLanguage()->translateString(
				$packet->message,
				array_map(fn(string $parameter) => $this->server->getLanguage()->translateString($parameter), $packet->parameters)
			)),
			//the title of a 0.14 popup is its source
			TextPacket::TYPE_POPUP, TextPacket::TYPE_JUKEBOX_POPUP => $this->create(LegacyTextPacket::TYPE_POPUP, $packet->message, ""),
			TextPacket::TYPE_TIP => $this->create(LegacyTextPacket::TYPE_TIP, "", $packet->message),
			default => null
		};
	}

	private function create(int $type, string $source, string $message) : LegacyTextPacket{
		$packet = new LegacyTextPacket();
		$packet->type = $type;
		$packet->source = mb_strcut($source, 0, self::MAX_OUTGOING_BYTES, 'UTF-8');
		$packet->message = mb_strcut($message, 0, self::MAX_OUTGOING_BYTES, 'UTF-8');
		return $packet;
	}
}