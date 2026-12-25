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

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Attribute;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Entity\UpdateAttribute;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\EntityLink;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\PlayerListEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Transition\PlayerListEntry as TransitionPlayerListEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\LegacyActorType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\PlayerListType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use function floor;
use function in_array;

final class ActorConverter{
	private const LAST_TYPE = 105;

	//first protocol => entity types that the older clients do not know
	private const LATER_TYPES = [
		ProtocolVersion::BE_1_2_0 => [30, 31, 58, 61, 62, 72, 73, 74, 75, 77, 78],
		ProtocolVersion::BE_1_1_0 => [29, 57, 102, 103, 104, 105],
		ProtocolVersion::BE_1_0_0_P => [28, 53, 54, 55, 70, 71, 76, 79, 87, 95, 101],
		ProtocolVersion::BE_0_16_0 => [49, 50, 51, 52, 56, 89, 91, 100]
	];

	private const ATTRIBUTES = [
		"minecraft:absorption" => "generic.absorption",
		"minecraft:player.saturation" => "player.saturation",
		"minecraft:player.exhaustion" => "player.exhaustion",
		"minecraft:knockback_resistance" => "generic.knockbackResistance",
		"minecraft:health" => "generic.health",
		"minecraft:movement" => "generic.movementSpeed",
		"minecraft:follow_range" => "generic.followRange",
		"minecraft:player.hunger" => "player.hunger",
		"minecraft:attack_damage" => "generic.attackDamage",
		"minecraft:player.level" => "player.level",
		"minecraft:player.experience" => "player.experience"
	];

	private static function getAttributeName(TransitionSession $session, string $name) : ?string{
		return isset(self::ATTRIBUTES[$name]) && $session->protocol >= ProtocolVersion::VARINTS ? $name : self::ATTRIBUTES[$name] ?? null;
	}

	/** @return list<Packet\Packet> */
	public function convertAttributes(TransitionSession $session, Packet\UpdateAttributesPacket $packet) : array{
		$result = new Transition\UpdateAttributesPacket();
		$result->actorRuntimeId = $session->actorIdToClient($packet->actorRuntimeId);
		foreach($packet->entries as $entry){
			$name = self::getAttributeName($session, $entry->id);
			if($name !== null){
				$result->entries[] = new UpdateAttribute($name, $entry->min, $entry->max, $entry->current, $entry->defaultMin, $entry->defaultMax, $entry->default, []);
			}
		}
		return $result->entries !== [] ? [$result] : [];
	}

	/** @return list<Packet\Packet> */
	public function convertPlayerList(TransitionSession $session, Packet\PlayerListPacket $packet) : array{
		$result = new Transition\PlayerListPacket();
		$result->type = $packet->type;
		$result->entries = [];
		foreach($packet->entries as $entry){
			$result->entries[] = $packet->type === PlayerListType::ADD ? self::convertPlayerListEntry($session, $entry) : new TransitionPlayerListEntry($entry->uuid);
		}
		return $result->entries !== [] ? [$result] : [];
	}

	private static function convertPlayerListEntry(TransitionSession $session, PlayerListEntry $entry) : TransitionPlayerListEntry{
		return new TransitionPlayerListEntry(
			$entry->uuid,
			$session->actorIdToClient($entry->actorUniqueId ?? 0),
			$entry->username ?? "",
			$entry->skinData !== null ? RawSkin::getId($entry->skinData) : "",
			$entry->skinData !== null ? RawSkin::getPixels($entry->skinData->skinImage) : ""
		);
	}

	/** @return list<Packet\Packet> */
	public function convertPlayer(TransitionSession $session, Packet\AddPlayerPacket $packet) : array{
		$result = new Transition\AddPlayerPacket();
		$result->uuid = $packet->uuid;
		$result->username = $packet->username;
		$result->actorUniqueId = $packet->actorUniqueId ?? $packet->actorRuntimeId;
		$result->actorRuntimeId = $packet->actorRuntimeId;
		$result->position = $packet->position;
		$result->motion = $packet->motion ?? new Vec3(0.0, 0.0, 0.0);
		$result->pitch = $packet->pitch;
		$result->headYaw = $packet->headYaw;
		$result->yaw = $packet->yaw;
		$result->item = $packet->item->itemStack;
		$result->metadata = $packet->metadata;
		return [$result, ...self::convertLinks($session, $packet->links)];
	}

	/** @return list<Packet\Packet> */
	public function convertActor(TransitionSession $session, Packet\AddActorPacket $packet) : array{
		try{
			$type = LegacyActorType::fromIdentifier($packet->type)->toPacket();
		}catch(\InvalidArgumentException){
			return [];
		}
		if(!self::isKnownType($session->protocol, $type)){
			return [];
		}
		$result = new Transition\AddEntityPacket();
		$result->actorUniqueId = $packet->actorUniqueId;
		$result->actorRuntimeId = $packet->actorRuntimeId;
		$result->type = $type;
		$result->position = $packet->position;
		$result->motion = $packet->motion ?? new Vec3(0.0, 0.0, 0.0);
		$result->pitch = $packet->pitch;
		$result->yaw = $packet->yaw;
		foreach($packet->attributes as $attribute){
			$name = self::getAttributeName($session, $attribute->id);
			if($name !== null){
				$result->attributes[] = new Attribute($name, $attribute->min, $attribute->max, $attribute->current, $attribute->default);
			}
		}
		$result->metadata = $packet->metadata;
		return [$result, ...self::convertLinks($session, $packet->links)];
	}

	private static function isKnownType(int $protocol, int $type) : bool{
		if($type > self::LAST_TYPE){
			return false;
		}
		foreach(self::LATER_TYPES as $firstProtocol => $types){
			if($protocol < $firstProtocol && in_array($type, $types, true)){
				return false;
			}
		}
		return true;
	}

	/** @return list<Packet\Packet> */
	public function convertItem(TransitionSession $session, Packet\AddItemActorPacket $packet) : array{
		$result = new Transition\AddItemEntityPacket();
		$result->actorUniqueId = $packet->actorUniqueId;
		$result->actorRuntimeId = $packet->actorRuntimeId;
		$result->item = $packet->item->itemStack;
		$result->position = $packet->position;
		$result->motion = $packet->motion ?? new Vec3(0.0, 0.0, 0.0);
		$result->metadata = $packet->metadata;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	public function convertPainting(TransitionSession $session, Packet\AddPaintingPacket $packet) : array{
		$result = new Transition\AddPaintingPacket();
		$result->actorUniqueId = $packet->actorUniqueId;
		$result->actorRuntimeId = $packet->actorRuntimeId;
		$result->blockPosition = new BlockPosition((int) floor($packet->position->x), (int) floor($packet->position->y), (int) floor($packet->position->z));
		$result->direction = $packet->direction;
		$result->title = $packet->title;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	public function convertArmor(TransitionSession $session, Packet\MobArmorEquipmentPacket $packet) : array{
		$result = new Transition\MobArmorEquipmentPacket();
		$result->actorRuntimeId = $session->actorIdToClient($packet->actorRuntimeId);
		$result->head = $packet->head->itemStack;
		$result->chest = $packet->chest->itemStack;
		$result->legs = $packet->legs->itemStack;
		$result->feet = $packet->feet->itemStack;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	public function convertHeldItem(TransitionSession $session, Packet\MobEquipmentPacket $packet) : array{
		if($packet->windowId !== 0){
			return []; //they have no second hand
		}
		if($packet->actorRuntimeId === $session->ownActorId){
			$session->hotbarSlot = $packet->hotbarSlot;
		}
		$result = new Transition\MobEquipmentPacket();
		$result->actorRuntimeId = $session->actorIdToClient($packet->actorRuntimeId);
		$result->item = $packet->item->itemStack;
		$result->inventorySlot = $packet->inventorySlot;
		$result->hotbarSlot = $packet->hotbarSlot;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	public function convertLink(TransitionSession $session, Packet\SetActorLinkPacket $packet) : array{
		return self::convertLinks($session, [$packet->link]);
	}

	/**
	 * @param array<EntityLink> $links
	 * @return list<Packet\Packet>
	 */
	private static function convertLinks(TransitionSession $session, array $links) : array{
		$packets = [];
		foreach($links as $link){
			$result = new Transition\SetEntityLinkPacket();
			$result->link = new EntityLink(
				$session->actorIdToClient($link->fromActorUniqueId),
				$session->actorIdToClient($link->toActorUniqueId),
				$link->type,
				$link->immediate,
				$link->causedByRider,
				$link->vehicleAngularVelocity
			);
			$packets[] = $result;
		}
		return $packets;
	}
}