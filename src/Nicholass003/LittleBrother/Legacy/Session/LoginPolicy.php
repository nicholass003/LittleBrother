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

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Packet\Legacy\LoginPacket;
use pocketmine\entity\InvalidSkinException;
use pocketmine\entity\Skin;
use pocketmine\event\player\PlayerPreLoginEvent;
use pocketmine\lang\KnownTranslationFactory;
use pocketmine\lang\Translatable;
use pocketmine\nbt\tag\StringTag;
use pocketmine\player\Player;
use pocketmine\player\PlayerInfo;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use Ramsey\Uuid\Uuid;
use function array_map;
use function in_array;
use function preg_replace;
use function str_contains;
use function strcasecmp;
use function strlen;
use function strtolower;
use function substr;

final class LoginPolicy{
	public const NAME_PREFIX = "L_";
	private const MAX_NAME_LENGTH = 16;
	private const LOCALE = "en_US";
	private const DEVICE_OS_UNKNOWN = -1;

	/** @var string[] lower case */
	private array $allowedNames;

	/** @param string[] $allowedNames */
	public function __construct(private Server $server, array $allowedNames){
		$this->allowedNames = array_map(strtolower(...), $allowedNames);
	}

	/** @return PlayerInfo|string the player to create, or why the login is refused */
	public function evaluate(LoginPacket $packet, string $ip, int $port) : PlayerInfo|string{
		if(!Player::isValidUserName($packet->username)){
			return "Invalid username";
		}
		//checked before anything that touches the disk
		if(!in_array(strtolower($packet->username), $this->allowedNames, true)){
			return "This name is not allowed to join with 0.14";
		}
		$name = self::NAME_PREFIX . $packet->username;
		//truncating instead would let two names share one player
		if(strlen($name) > self::MAX_NAME_LENGTH){
			return "Names used with 0.14 may have at most " . (self::MAX_NAME_LENGTH - strlen(self::NAME_PREFIX)) . " characters";
		}

		foreach($this->server->getNetwork()->getSessionManager()->getSessions() as $session){
			$info = $session->getPlayerInfo();
			if($info !== null && strcasecmp($info->getUsername(), $name) === 0){
				return "$name is already connected";
			}
		}
		if($this->server->getPlayerExact($name) !== null){
			return "$name is already connected";
		}
		if($this->server->isOp($name)){
			return "Operators cannot join with 0.14";
		}
		$xuid = $this->server->getOfflinePlayerData($name)?->getTag(Player::TAG_LAST_KNOWN_XUID);
		if($xuid instanceof StringTag && $xuid->getValue() !== ""){
			return "$name belongs to an authenticated player";
		}

		try{
			$skin = $this->createSkin($packet);
		}catch(InvalidSkinException $e){
			return "Invalid skin";
		}
		//the UUID sent by the client is ignored, it could claim the UUID of another player
		$uuid = Uuid::uuid3(Uuid::NAMESPACE_DNS, "littlebrother-legacy:" . strtolower($name));
		$info = new PlayerInfo($name, $uuid, $skin, self::LOCALE, [
			"DeviceOS" => self::DEVICE_OS_UNKNOWN,
			"LanguageCode" => self::LOCALE,
			"ThirdPartyName" => $name
		]);

		$event = new PlayerPreLoginEvent($info, $ip, $port, $this->server->requiresAuthentication());
		if($this->server->getNetwork()->getValidConnectionCount() >= $this->server->getMaxPlayers()){
			$event->setKickFlag(PlayerPreLoginEvent::KICK_FLAG_SERVER_FULL, KnownTranslationFactory::disconnectionScreen_serverFull());
		}
		if(!$this->server->isWhitelisted($name)){
			$event->setKickFlag(PlayerPreLoginEvent::KICK_FLAG_SERVER_WHITELISTED, KnownTranslationFactory::pocketmine_disconnect_whitelisted());
		}
		if($this->server->getNameBans()->isBanned($name) || $this->server->getIPBans()->isBanned($ip)){
			$event->setKickFlag(PlayerPreLoginEvent::KICK_FLAG_BANNED, KnownTranslationFactory::pocketmine_disconnect_ban_noReason());
		}
		$event->call();
		if(!$event->isAllowed()){
			$message = $event->getFinalDisconnectScreenMessage();
			return TextFormat::clean($message instanceof Translatable ? $this->server->getLanguage()->translate($message) : $message);
		}
		return $info;
	}

	private function createSkin(LoginPacket $packet) : Skin{
		$id = substr(preg_replace('/[^A-Za-z0-9_.\-]/', "", $packet->skinName) ?? "", 0, 64);
		$slim = str_contains($id, "Alex") || str_contains($id, "Slim");
		return new Skin(
			$id !== "" ? $id : "Standard_Custom",
			$packet->skin,
			"",
			$slim ? "geometry.humanoid.customSlim" : "geometry.humanoid.custom"
		);
	}
}