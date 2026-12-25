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

namespace Nicholass003\LittleBrother\Command;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\CortexPE\Commando\args\IntegerArgument;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\CortexPE\Commando\BaseCommand;
use Nicholass003\LittleBrother\LittleBrother;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use pocketmine\command\CommandSender;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\player\Player;
use pocketmine\plugin\Plugin;
use pocketmine\utils\TextFormat;
use function array_chunk;
use function array_diff;
use function array_map;
use function array_values;
use function count;
use function implode;
use function max;
use function min;

class ProtocolCommand extends BaseCommand{

	//old clients can not scroll their chat
	private const LINES_PER_PAGE = 8;
	private const VERSIONS_PER_LINE = 2;

	/** @var LittleBrother */
	protected Plugin $plugin;

	protected function prepare() : void{
		$this->setPermission('littlebrother.command');
		$this->registerArgument(0, new IntegerArgument("page", true));
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void{
		$protocols = array_values(array_diff(ProtocolVersion::SUPPORTED_PROTOCOLS, ProtocolVersion::LEGACY_PROTOCOLS)); //0.14 has its own port
		$pages = array_chunk(array_chunk($protocols, self::VERSIONS_PER_LINE), self::LINES_PER_PAGE);
		if(isset($args["page"])){
			$this->sendPage($sender, $pages, max(1, min(count($pages), $args["page"])));
			return;
		}

		if($sender instanceof Player){
			$storage = $this->plugin->getProtocolStorage();
			$protocol = $storage->get($sender->getNetworkSession());
			if($protocol === null){
				$sender->sendMessage(TextFormat::RED . "Protocol version could not be detected.");
				return;
			}
			$version = $storage->getMinecraftVersion($sender->getNetworkSession());
			$sender->sendMessage(TextFormat::AQUA . "Your client: " . self::describe($protocol, $version !== null ? "v$version" : self::getVersionName($protocol)));
		}

		$sender->sendMessage(TextFormat::LIGHT_PURPLE . "Server: " . self::describe(ProtocolInfo::CURRENT_PROTOCOL, self::getVersionName(ProtocolInfo::CURRENT_PROTOCOL)));
		$sender->sendMessage(TextFormat::LIGHT_PURPLE . "Supported: " . TextFormat::YELLOW . self::getVersionName(min($protocols)) . TextFormat::GRAY . " to " . TextFormat::YELLOW . self::getVersionName(max($protocols)) . TextFormat::GRAY . " (" . count($protocols) . " versions)");
		$sender->sendMessage(TextFormat::GRAY . "All versions: /$aliasUsed <1-" . count($pages) . ">");
	}

	/** @param list<list<list<int>>> $pages */
	private function sendPage(CommandSender $sender, array $pages, int $page) : void{
		$sender->sendMessage(TextFormat::LIGHT_PURPLE . "Supported versions, page $page of " . count($pages));
		foreach($pages[$page - 1] as $protocols){
			$sender->sendMessage(implode(TextFormat::GRAY . ", ", array_map(static fn(int $protocol) : string => self::describe($protocol, self::getVersionName($protocol)), $protocols)));
		}
	}

	private static function getVersionName(int $protocol) : string{
		return ProtocolVersion::MINECRAFT_VERSIONS[$protocol] ?? "Unknown";
	}

	private static function describe(int $protocol, string $version) : string{
		return TextFormat::YELLOW . $version . TextFormat::GRAY . " (" . TextFormat::GREEN . $protocol . TextFormat::GRAY . ")";
	}
}