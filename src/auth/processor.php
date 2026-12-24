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

namespace Nicholass003\LittleBrother\Auth;

use Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\LittleBrother;
use pocketmine\entity\InvalidSkinException;
use pocketmine\event\player\PlayerPreLoginEvent;
use pocketmine\lang\KnownTranslationFactory;
use pocketmine\lang\Translatable;
use pocketmine\network\mcpe\auth\ProcessOpenIdLoginTask;
use pocketmine\network\mcpe\auth\ProcessSelfSignedLoginTask;
use pocketmine\network\mcpe\JwtException;
use pocketmine\network\mcpe\JwtUtils;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\protocol\LoginPacket;
use pocketmine\network\mcpe\protocol\types\login\AuthenticationInfo;
use pocketmine\network\mcpe\protocol\types\login\AuthenticationType;
use pocketmine\network\mcpe\protocol\types\login\clientdata\ClientData;
use pocketmine\network\mcpe\protocol\types\login\clientdata\ClientDataToSkinDataHelper;
use pocketmine\player\Player;
use pocketmine\player\PlayerInfo;
use pocketmine\player\XboxLivePlayerInfo;
use pocketmine\Server;
use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\UuidInterface;
use function base64_decode;
use function chr;
use function gettype;
use function is_object;
use function is_string;
use function json_decode;
use function json_encode;
use function md5;
use function ord;
use const JSON_THROW_ON_ERROR;

final class LoginProcessor{

	private static function calculateUuidFromXuid(string $xuid) : UuidInterface{
		$hash = md5("pocket-auth-1-xuid:" . $xuid, true);

		$hash[6] = chr((ord($hash[6]) & 0x0f) | 0x30);
		$hash[8] = chr((ord($hash[8]) & 0x3f) | 0x80);

		return Uuid::fromBytes($hash);
	}

	public static function process(NetworkSession $session, LoginPacket $packet) : AuthResult{
		$authInfoJson = json_decode(
			$packet->authInfoJson,
			false,
			flags: JSON_THROW_ON_ERROR
		);

		if(!is_object($authInfoJson)){
			throw new \RuntimeException(
				"Unexpected auth info type: " . gettype($authInfoJson)
			);
		}

		$mapper = self::createMapper();

		$keyId = null;
		$authInfo = $mapper->map(
			$authInfoJson,
			new AuthenticationInfo()
		);

		try{
			[$authHeader, $authClaims] = JwtUtils::parse($authInfo->Token);
		}catch(JwtException $e){
			throw new \RuntimeException(
				"Failed parsing auth token: " . $e->getMessage()
			);
		}

		if($authInfo->AuthenticationType === AuthenticationType::FULL->value){
			$username = (string) $authClaims["xname"];
			$xuid = (string) $authClaims["xid"];
			$uuid = self::calculateUuidFromXuid($xuid);

			$clientPublicKey = base64_decode(
				(string) $authClaims["cpk"],
				true
			);

			if($clientPublicKey === false){
				throw new \RuntimeException("Invalid self-signed key");
			}

			$keyId = $authHeader["kid"] ?? null;
			if(!is_string($keyId)){
				throw new \RuntimeException("Missing authentication key ID");
			}

		}elseif($authInfo->AuthenticationType === AuthenticationType::SELF_SIGNED->value){
			$username = (string) $authClaims["xname"];
			$xuid = "";

			if(!Uuid::isValid((string) $authClaims["leguuid"])){
				throw new \RuntimeException("Invalid UUID");
			}

			$uuid = Uuid::fromString((string) $authClaims["leguuid"]);

			$clientPublicKey = base64_decode(
				(string) $authClaims["cpk"],
				true
			);

			if($clientPublicKey === false){
				throw new \RuntimeException("Invalid self-signed key");
			}
		}else{
			throw new \RuntimeException("Unsupported authentication type");
		}

		if(!Player::isValidUserName($username)){
			throw new \RuntimeException("Invalid username");
		}

		try{
			[, $clientClaims] = JwtUtils::parse($packet->clientDataJwt);
		}catch(JwtException $e){
			throw new \RuntimeException(
				"Failed parsing client data: " . $e->getMessage()
			);
		}

		ClientDataUpgrader::upgrade($clientClaims);

		$clientClaimsObject = json_decode(
			json_encode($clientClaims, JSON_THROW_ON_ERROR),
			false,
			flags: JSON_THROW_ON_ERROR
		);

		$clientData = $mapper->map(
			$clientClaimsObject,
			new ClientData()
		);

		$gameVersion = (string) ($clientClaims["GameVersion"] ?? "");
		$minecraftVersion = MinecraftVersionNetwork::tryFrom($gameVersion);

		try{
			$skin = $session->getTypeConverter()
				->getSkinAdapter()
				->fromSkinData(
					ClientDataToSkinDataHelper::fromClientData($clientData)
				);

		}catch(\InvalidArgumentException | InvalidSkinException $e){
			throw new \RuntimeException(
				"Invalid skin: " . $e->getMessage()
			);
		}

		$playerInfo = $xuid !== ""
			? new XboxLivePlayerInfo(
				$xuid,
				$username,
				$uuid,
				$skin,
				$clientData->LanguageCode,
				(array) $clientData
			)
			: new PlayerInfo(
				$username,
				$uuid,
				$skin,
				$clientData->LanguageCode,
				(array) $clientData
			);

		return new AuthResult(
			$playerInfo,
			$clientClaims,
			$authInfo->Token,
			$packet->clientDataJwt,
			$clientPublicKey,
			$keyId,
			$minecraftVersion
		);
	}

	private static function checkAccess(Server $server, NetworkSession $session, PlayerInfo $info) : ?bool{
		$network = $server->getNetwork();
		$network->getSessionManager()->markLoginReceived($session); //only marked sessions count towards the player limit

		$name = $info->getUsername();
		$event = new PlayerPreLoginEvent($info, $session->getIp(), $session->getPort(), $server->requiresAuthentication());
		if($network->getValidConnectionCount() > $server->getMaxPlayers()){
			$event->setKickFlag(PlayerPreLoginEvent::KICK_FLAG_SERVER_FULL, KnownTranslationFactory::disconnectionScreen_serverFull());
		}
		if(!$server->isWhitelisted($name)){
			$event->setKickFlag(PlayerPreLoginEvent::KICK_FLAG_SERVER_WHITELISTED, KnownTranslationFactory::pocketmine_disconnect_whitelisted());
		}

		$nameBan = $server->getNameBans()->getEntry($name);
		$ipBan = $server->getIPBans()->getEntry($session->getIp());
		if($nameBan !== null){
			$reason = $nameBan->getReason();
			$event->setKickFlag(PlayerPreLoginEvent::KICK_FLAG_BANNED, $reason === "" ? KnownTranslationFactory::pocketmine_disconnect_ban_noReason() : KnownTranslationFactory::pocketmine_disconnect_ban($reason));
		}elseif($ipBan !== null){
			$reason = $ipBan->getReason();
			$event->setKickFlag(PlayerPreLoginEvent::KICK_FLAG_BANNED, KnownTranslationFactory::pocketmine_disconnect_ban($reason !== "" ? $reason : KnownTranslationFactory::pocketmine_disconnect_ban_ip()));
		}

		$event->call();
		if(!$event->isAllowed()){
			$session->disconnect($event->getFinalDisconnectReason(), $event->getFinalDisconnectScreenMessage());
			return null;
		}

		return $event->isAuthRequired();
	}

	public static function verify(NetworkSession $session, AuthResult $result) : void{
		$server = Server::getInstance();
		$authRequired = self::checkAccess($server, $session, $result->playerInfo);
		if($authRequired === null){
			return;
		}

		$session->setHandler(null); //drop packets received during login verification

		$onCompletion = static function(bool $authenticated, bool $authRequired, Translatable|string|null $error, ?string $clientPublicKey) use ($session, $result) : void{
			self::complete($session, $result, $authenticated, $authRequired, $error, $clientPublicKey);
		};

		$keyId = $result->keyId;
		if($keyId === null){
			$server->getAsyncPool()->submitTask(new ProcessSelfSignedLoginTask($result->token, $result->clientPublicKey, $result->clientDataJwt, $authRequired, $onCompletion));
			return;
		}

		$server->getAuthKeyProvider()->getKey($keyId)->onCompletion(
			static function(array $issuerAndKey) use ($server, $result, $authRequired, $onCompletion) : void{
				[$issuer, $mojangPublicKey] = $issuerAndKey;
				$server->getAsyncPool()->submitTask(new ProcessOpenIdLoginTask($result->token, $issuer, $mojangPublicKey, $result->clientDataJwt, $authRequired, $onCompletion));
			},
			static fn() => $onCompletion(false, $authRequired, "Unrecognized authentication key ID: $keyId", null)
		);
	}

	private static function complete(NetworkSession $session, AuthResult $result, bool $authenticated, bool $authRequired, Translatable|string|null $error, ?string $clientPublicKey) : void{
		if(!$session->isConnected()){
			return;
		}

		$reflection = new \ReflectionObject($session);

		$infoProperty = $reflection->getProperty("info");
		$infoProperty->setAccessible(true);
		$infoProperty->setValue($session, $result->playerInfo);

		$finish = static fn() => self::finish($session, $result, $authenticated, $authRequired, $error, $clientPublicKey);
		$plugin = LittleBrother::getInstance();
		$protocol = $plugin->getProtocolStorage()->getProtocol($session);
		if($protocol === null || $error !== null || ($authRequired && !$authenticated)){
			$finish(); //nothing is translated for a refused login
			return;
		}
		$plugin->getRuntimeBlockMapper()->load($protocol)->onCompletion(
			$finish,
			static fn() => $session->disconnect("Block data of this version could not be loaded")
		);
	}

	private static function finish(NetworkSession $session, AuthResult $result, bool $authenticated, bool $authRequired, Translatable|string|null $error, ?string $clientPublicKey) : void{
		if(!$session->isConnected()){
			return;
		}

		$authMethod = (new \ReflectionObject($session))->getMethod("setAuthenticationStatus");
		$authMethod->setAccessible(true);

		$authMethod->invoke(
			$session,
			$authenticated,
			$authRequired,
			$error,
			$clientPublicKey
		);

		if($result->minecraftVersion !== null){
			$plugin = LittleBrother::getInstance();
			$protocol = $plugin->getProtocolStorage()->getProtocol($session);
			if($protocol !== null){
				$plugin->getProtocolStorage()->set($session, $protocol, $result->minecraftVersion);
			}
		}
	}

	private static function createMapper() : \JsonMapper{
		$mapper = new \JsonMapper();
		$mapper->bExceptionOnMissingData = true;
		$mapper->bStrictObjectTypeChecking = true;
		$mapper->bEnforceMapType = false;
		return $mapper;
	}
}
