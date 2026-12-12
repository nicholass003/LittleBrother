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

namespace Nicholass003\LittleBrother\Legacy\View;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Legacy\EntityMetadata;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Legacy\EntityMovement;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Legacy\MetadataProperty;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Legacy\PlayerListEntry;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Legacy\AddPlayerPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Legacy\BatchPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Legacy\MobArmorEquipmentPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Legacy\MobEquipmentPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Legacy\MoveEntityPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Legacy\PlayerListPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Legacy\RemovePlayerPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Legacy\SetEntityDataPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Legacy\Session\Connection;
use Nicholass003\LittleBrother\Legacy\World\ItemMapper;
use pocketmine\entity\Skin;
use pocketmine\player\Player;
use function array_push;
use function spl_object_id;
use function str_contains;
use function strlen;
use function substr;

final class PlayerView implements View{
	private const EYE_HEIGHT = 1.62;

	private const METADATA_FLAGS = 0;
	private const METADATA_AIR = 1;
	private const METADATA_NAME_TAG = 2;
	private const METADATA_SHOW_NAME_TAG = 3;
	private const METADATA_SILENT = 4;
	private const METADATA_NO_AI = 15;
	private const FLAG_SNEAKING = 1 << 1;
	private const FLAG_SPRINTING = 1 << 3;
	private const FULL_AIR = 300;

	private const SKIN_64 = 64 * 64 * 4;
	private const SKIN_128 = 128 * 128 * 4;

	public function __construct(private ItemMapper $items){}

	/** @return Packet[] what changed since the last call */
	public function update(Connection $connection, Player $self) : array{
		$visible = [];
		foreach($self->getWorld()->getPlayers() as $other){
			if($other !== $self && $other->isAlive() && isset($other->getViewers()[spl_object_id($self)])){
				$visible[$other->getId()] = $other;
			}
		}

		$packets = [];
		foreach($connection->visiblePlayers as $id => $state){
			//a changed skin is only taken by adding the player again
			if(!isset($visible[$id]) || $visible[$id]->getSkin() !== $state["skin"]){
				$remove = new RemovePlayerPacket();
				$remove->eid = $id;
				$remove->clientId = $state["uuid"];
				$list = new PlayerListPacket();
				$list->type = PlayerListPacket::TYPE_REMOVE;
				$list->entries = [$state["uuid"]];
				array_push($packets, $remove, $list);
				unset($connection->visiblePlayers[$id]);
			}
		}

		$movements = [];
		foreach($visible as $id => $other){
			$location = $other->getLocation();
			$position = [$location->x, $location->y, $location->z, $location->yaw, $location->pitch];
			$flags = ($other->isSneaking() ? self::FLAG_SNEAKING : 0) | ($other->isSprinting() ? self::FLAG_SPRINTING : 0);
			$movement = new EntityMovement($id, $location->x, $location->y + self::EYE_HEIGHT, $location->z, $location->yaw, $location->yaw, $location->pitch);

			$held = $this->items->toLegacy($other->getInventory()->getItemInHand());
			$armor = [];
			foreach($other->getArmorInventory()->getContents(true) as $piece){
				$armor[] = $this->items->toLegacy($piece);
			}
			$state = $connection->visiblePlayers[$id] ?? null;
			if($state === null){
				$uuid = $other->getUniqueId()->getBytes();
				array_push($packets, $this->listAdd($uuid, $other), $this->add($uuid, $other, $flags, $held));
				if(self::dressed($armor)){
					$packets[] = $this->armor($id, $armor);
				}
				$movements[] = $movement;
			}else{
				$uuid = $state["uuid"];
				if(!InventoryView::same($held, $state["held"])){
					$packets[] = $this->held($id, $held, $other->getInventory()->getHeldItemIndex());
				}
				if(self::dressed($armor) || self::dressed($state["armor"])){
					foreach($armor as $slot => $piece){
						if(!InventoryView::same($piece, $state["armor"][$slot])){
							$packets[] = $this->armor($id, $armor);
							break;
						}
					}
				}
				if($state["position"] !== $position){
					$movements[] = $movement;
				}
				$changed = [];
				if($state["flags"] !== $flags){
					$changed[] = new MetadataProperty(self::METADATA_FLAGS, MetadataProperty::TYPE_BYTE, $flags);
				}
				if($state["nameTag"] !== $other->getNameTag()){
					$changed[] = new MetadataProperty(self::METADATA_NAME_TAG, MetadataProperty::TYPE_STRING, $other->getNameTag());
				}
				if($changed !== []){
					$data = new SetEntityDataPacket();
					$data->eid = $id;
					$data->metadata = new EntityMetadata($changed);
					$packets[] = $data;
				}
			}
			$connection->visiblePlayers[$id] = ["uuid" => $uuid, "position" => $position, "flags" => $flags, "skin" => $other->getSkin(), "nameTag" => $other->getNameTag(), "held" => $held, "armor" => $armor];
		}

		if($movements !== []){
			$move = new MoveEntityPacket();
			$move->entities = $movements;
			$packets[] = $move;
		}
		return $packets;
	}

	private function listAdd(string $uuid, Player $player) : BatchPacket{
		$skin = $player->getSkin();
		$list = new PlayerListPacket();
		$list->type = PlayerListPacket::TYPE_ADD;
		$list->entries = [new PlayerListEntry($uuid, $player->getId(), $player->getName(), $this->skinName($skin), $this->skinData($skin))];
		$batch = new BatchPacket();
		$batch->packets = [$list];
		return $batch;
	}

	/** @param ItemStack[] $armor */
	private static function dressed(array $armor) : bool{
		foreach($armor as $piece){
			if($piece->id !== 0){
				return true;
			}
		}
		return false;
	}

	private function held(int $id, ItemStack $item, int $slot) : MobEquipmentPacket{
		$packet = new MobEquipmentPacket();
		$packet->eid = $id;
		$packet->item = $item;
		$packet->slot = $slot;
		$packet->selectedSlot = $slot;
		return $packet;
	}

	/** @param ItemStack[] $armor helmet, chestplate, leggings and boots */
	private function armor(int $id, array $armor) : MobArmorEquipmentPacket{
		$packet = new MobArmorEquipmentPacket();
		$packet->eid = $id;
		$packet->slots = $armor;
		return $packet;
	}

	private function add(string $uuid, Player $player, int $flags, ItemStack $held) : AddPlayerPacket{
		$location = $player->getLocation();
		$packet = new AddPlayerPacket();
		$packet->uuid = $uuid;
		$packet->username = $player->getName();
		$packet->eid = $player->getId();
		$packet->x = $location->x;
		$packet->y = $location->y;
		$packet->z = $location->z;
		$packet->speedX = 0.0;
		$packet->speedY = 0.0;
		$packet->speedZ = 0.0;
		$packet->yaw = $location->yaw;
		$packet->headYaw = $location->yaw;
		$packet->pitch = $location->pitch;
		$packet->item = $held;
		$packet->metadata = new EntityMetadata([
			new MetadataProperty(self::METADATA_FLAGS, MetadataProperty::TYPE_BYTE, $flags),
			new MetadataProperty(self::METADATA_AIR, MetadataProperty::TYPE_SHORT, self::FULL_AIR),
			new MetadataProperty(self::METADATA_NAME_TAG, MetadataProperty::TYPE_STRING, $player->getNameTag()),
			new MetadataProperty(self::METADATA_SHOW_NAME_TAG, MetadataProperty::TYPE_BYTE, 1),
			new MetadataProperty(self::METADATA_SILENT, MetadataProperty::TYPE_BYTE, 0),
			new MetadataProperty(self::METADATA_NO_AI, MetadataProperty::TYPE_BYTE, 0)
		]);
		return $packet;
	}

	private function skinName(Skin $skin) : string{
		return str_contains($skin->getGeometryName(), "Slim") || str_contains($skin->getSkinId(), "Alex") ? "Standard_Alex" : "Standard_Custom";
	}

	private function skinData(Skin $skin) : string{
		$data = $skin->getSkinData();
		if(strlen($data) !== self::SKIN_128){
			return $data;
		}
		$small = "";
		for($y = 0; $y < 64; ++$y){
			for($x = 0; $x < 64; ++$x){
				$small .= substr($data, ($y * 2 * 128 + $x * 2) * 4, 4);
			}
		}
		return strlen($small) === self::SKIN_64 ? $small : $data;
	}
}