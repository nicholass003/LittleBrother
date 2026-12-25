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

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\NetworkInventoryAction;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\NormalTransactionData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\ReleaseItemTransactionData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\TransactionData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\UseItemOnEntityTransactionData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\UseItemTransactionData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\ActorEventType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\HandSlot;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\InteractAction;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\InventoryActionSourceType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\PredictedResult;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\TextType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\TriggerType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\ProtocolVersion as AxiomProtocolVersion;
use Nicholass003\LittleBrother\Protocol\OlderClientTransactions;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\AbilitiesReplacer;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\FlyingReplacer;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\MovementReplacer;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\protocol\types\inventory\ReleaseItemTransactionData as ServerReleaseItemTransactionData;
use pocketmine\network\mcpe\protocol\types\inventory\UseItemOnEntityTransactionData as ServerUseItemOnEntityTransactionData;
use pocketmine\network\mcpe\protocol\types\inventory\UseItemTransactionData as ServerUseItemTransactionData;
use pocketmine\network\mcpe\protocol\types\PlayerAction;
use function array_keys;
use function array_walk_recursive;
use function in_array;
use function is_array;
use function is_scalar;
use function json_decode;

final class InboundConverter{
	private const HOTBAR_LINK_WINDOW = 0x7a;
	private const HOTBAR_SIZE = WindowConverter::HOTBAR_SIZE;
	private const NO_SLOT = 0xff;
	private const NO_SLOTS_OLDEST = [0, 0x28, self::NO_SLOT];

	private const ACTION_RELEASE_ITEM = 5;
	private const ACTION_DIMENSION_CHANGE_ACK = 13;
	private const LAST_ACTION = 16;

	private const LAST_FACE = 5;

	/** @var array<int, \Closure> */
	private array $converters;

	private MovementReplacer $movement;
	private FlyingReplacer $flying;

	public function __construct(){
		$this->movement = new MovementReplacer();
		$this->flying = new FlyingReplacer();

		$this->converters = [
			Transition\AdventureSettingsPacket::ID => $this->convertAdventureSettings(...),
			Transition\BlockEntityDataPacket::ID => $this->convertTile(...),
			Transition\BlockPickRequestPacket::ID => $this->convertBlockPick(...),
			Transition\CommandStepPacket::ID => $this->convertCommand(...),
			Transition\ContainerClosePacket::ID => $this->convertClose(...),
			Transition\ContainerSetSlotPacket::ID => $this->convertSlot(...),
			Transition\CraftingEventPacket::ID => $this->convertCrafting(...),
			Transition\DropItemPacket::ID => $this->convertDrop(...),
			Transition\EntityEventPacket::ID => $this->convertEntityEvent(...),
			Transition\InteractPacket::ID => $this->convertInteract(...),
			Transition\ItemFrameDropItemPacket::ID => $this->convertItemFrame(...),
			Transition\LoginPacket::ID => $this->convertLogin(...),
			Transition\MapInfoRequestPacket::ID => $this->convertMapRequest(...),
			Transition\MobEquipmentPacket::ID => $this->convertHeldItem(...),
			Transition\MovePlayerPacket::ID => $this->convertMovePlayer(...),
			Transition\PlayerActionPacket::ID => $this->convertPlayerAction(...),
			Transition\RemoveBlockPacket::ID => $this->convertRemoveBlock(...),
			Transition\RequestChunkRadiusPacket::ID => $this->convertChunkRadius(...),
			Transition\ResourcePackChunkRequestPacket::ID => $this->convertPackChunkRequest(...),
			Transition\ResourcePackClientResponsePacket::ID => $this->convertPackResponse(...),
			Transition\TextPacket::ID => $this->convertText(...),
			Transition\UseItemPacket::ID => $this->convertUseItem(...)
		];
	}

	/** @return list<int> */
	public function getPacketIds() : array{
		return array_keys($this->converters);
	}

	/** @return list<Packet\Packet> */
	public function convert(TransitionSession $session, Packet\Packet $packet) : array{
		return ($this->converters[$packet::ID])($session, $packet);
	}

	private static function wrap(ItemStack $item) : ItemStackWrapper{
		return new ItemStackWrapper($item->id !== 0 ? 1 : 0, $item);
	}

	private static function air() : ItemStack{
		return new ItemStack(0, 0, 0, 0, "");
	}

	private static function createTransaction(TransactionData $data) : Packet\InventoryTransactionPacket{
		$result = new Packet\InventoryTransactionPacket();
		$result->trData = $data;
		return $result;
	}

	private static function createUseItem(TransitionSession $session, int $action, BlockPosition $position, int $face, ItemStack $item, ?Vec3 $playerPosition = null, ?Vec3 $clickPosition = null) : Packet\InventoryTransactionPacket{
		$zero = new Vec3(0.0, 0.0, 0.0);
		return self::createTransaction(new UseItemTransactionData(
			actions: [],
			actionType: $action,
			triggerType: TriggerType::PLAYER_INPUT,
			blockPosition: $position,
			face: $face,
			hotbarSlot: $session->hotbarSlot,
			hand: HandSlot::MAINHAND,
			itemInHand: self::wrap($item),
			playerPosition: $playerPosition ?? $zero,
			clickPosition: $clickPosition ?? $zero,
			blockRuntimeId: 0,
			clientInteractPrediction: PredictedResult::SUCCESS
		));
	}

	private static function createAction(int $action, BlockPosition $position, int $face) : Packet\PlayerActionPacket{
		$result = new Packet\PlayerActionPacket();
		$result->actorRuntimeId = 0;
		$result->action = $action;
		$result->blockPosition = $result->resultPosition = $position;
		$result->face = $face;
		return $result;
	}

	/** @return list<Packet\Packet> */
	private function convertLogin(TransitionSession $session, Transition\LoginPacket $packet) : array{
		$result = new Packet\LoginPacket();
		$result->protocol = AxiomProtocolVersion::from(ProtocolInfo::CURRENT_PROTOCOL);
		$result->authInfoJson = $packet->authInfoJson;
		$result->clientDataJwt = $packet->clientDataJwt;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertPackResponse(TransitionSession $session, Transition\ResourcePackClientResponsePacket $packet) : array{
		$result = new Packet\ResourcePackClientResponsePacket();
		$result->status = $packet->status;
		$result->packIds = $packet->packIds;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertPackChunkRequest(TransitionSession $session, Transition\ResourcePackChunkRequestPacket $packet) : array{
		$result = new Packet\ResourcePackChunkRequestPacket();
		$result->packId = $packet->packId;
		$result->chunkIndex = $packet->chunkIndex;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertChunkRadius(TransitionSession $session, Transition\RequestChunkRadiusPacket $packet) : array{
		$result = new Packet\RequestChunkRadiusPacket();
		$result->radius = $result->maxRadius = $packet->radius;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertText(TransitionSession $session, Transition\TextPacket $packet) : array{
		return $packet->type === Transition\TextPacket::TYPE_CHAT ? [self::createChat($packet->message)] : [];
	}

	/** @return list<Packet\Packet> */
	private function convertCommand(TransitionSession $session, Transition\CommandStepPacket $packet) : array{
		$message = "/" . $packet->command;
		$arguments = json_decode($packet->inputJson, true);
		if(is_array($arguments)){
			array_walk_recursive($arguments, static function(mixed $argument) use (&$message) : void{
				if(is_scalar($argument)){
					$message .= " " . $argument;
				}
			});
		}
		return [self::createChat($message)];
	}

	private static function createChat(string $message) : Packet\TextPacket{
		$result = new Packet\TextPacket();
		$result->type = TextType::CHAT;
		$result->message = $message;
		return $result;
	}

	/** @return list<Packet\Packet> */
	private function convertMovePlayer(TransitionSession $session, Transition\MovePlayerPacket $packet) : array{
		$movement = new Packet\MovePlayerPacket();
		$movement->position = $packet->position;
		$movement->pitch = $packet->pitch;
		$movement->yaw = $packet->yaw;
		$movement->headYaw = $packet->headYaw;
		return [$this->movement->replace($session->protocol, $movement)];
	}

	/** @return list<Packet\Packet> */
	private function convertAdventureSettings(TransitionSession $session, Transition\AdventureSettingsPacket $packet) : array{
		if($session->protocol < ProtocolVersion::VARINTS){
			return []; //they do not tell whether the player flies
		}
		$settings = new Packet\AdventureSettingsPacket();
		$settings->flags = $packet->flags & AbilitiesReplacer::FLAG_FLYING;
		$action = $this->flying->replace($session->protocol, $settings);
		return $action !== null ? [$action] : [];
	}

	/** @return list<Packet\Packet> */
	private function convertPlayerAction(TransitionSession $session, Transition\PlayerActionPacket $packet) : array{
		if($packet->action === self::ACTION_RELEASE_ITEM){
			return [self::createTransaction(new ReleaseItemTransactionData([], ServerReleaseItemTransactionData::ACTION_RELEASE, $session->hotbarSlot, self::wrap(self::air()), new Vec3(0.0, 0.0, 0.0)))];
		}
		if($packet->action < 0 || $packet->action > self::LAST_ACTION){
			return [];
		}
		$action = $packet->action === self::ACTION_DIMENSION_CHANGE_ACK ? PlayerAction::DIMENSION_CHANGE_ACK : $packet->action;
		return [self::createAction($action, $packet->blockPosition, $packet->face)];
	}

	/** @return list<Packet\Packet> */
	private function convertRemoveBlock(TransitionSession $session, Transition\RemoveBlockPacket $packet) : array{
		return [self::createUseItem($session, ServerUseItemTransactionData::ACTION_BREAK_BLOCK, $packet->blockPosition, 0, self::air())];
	}

	/** @return list<Packet\Packet> */
	private function convertUseItem(TransitionSession $session, Transition\UseItemPacket $packet) : array{
		$isBlock = $packet->face >= 0 && $packet->face <= self::LAST_FACE;
		return [self::createUseItem(
			$session,
			$isBlock ? ServerUseItemTransactionData::ACTION_CLICK_BLOCK : ServerUseItemTransactionData::ACTION_CLICK_AIR,
			$packet->blockPosition,
			$isBlock ? $packet->face : 0,
			$packet->item,
			$packet->playerPosition,
			$packet->clickPosition
		)];
	}

	/** @return list<Packet\Packet> */
	private function convertEntityEvent(TransitionSession $session, Transition\EntityEventPacket $packet) : array{
		return $packet->eventId === ActorEventType::USE_ITEM->value ?
			[self::createUseItem($session, ServerUseItemTransactionData::ACTION_CLICK_AIR, new BlockPosition(0, 0, 0), 0, self::air())] :
			[];
	}

	/** @return list<Packet\Packet> */
	private function convertInteract(TransitionSession $session, Transition\InteractPacket $packet) : array{
		$target = $session->actorIdToServer($packet->targetActorRuntimeId);
		$action = match($packet->action){
			InteractAction::DAMAGE->value => ServerUseItemOnEntityTransactionData::ACTION_ATTACK,
			InteractAction::INTERACT->value => ServerUseItemOnEntityTransactionData::ACTION_INTERACT,
			default => null
		};
		if($action !== null){
			$zero = new Vec3(0.0, 0.0, 0.0);
			return [self::createTransaction(new UseItemOnEntityTransactionData([], $target, $action, $session->hotbarSlot, self::wrap(self::air()), $zero, $zero))];
		}
		if($packet->action !== InteractAction::LEAVE_VEHICLE->value){
			return [];
		}
		$result = new Packet\InteractPacket();
		$result->action = InteractAction::LEAVE_VEHICLE;
		$result->targetActorRuntimeId = $target;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertTile(TransitionSession $session, Transition\BlockEntityDataPacket $packet) : array{
		$nbt = TileConverter::readSign($session->protocol, $packet->nbtData);
		if($nbt === null){
			return [];
		}
		$result = new Packet\BlockActorDataPacket();
		$result->blockPosition = $packet->blockPosition;
		$result->nbtData = $nbt;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertItemFrame(TransitionSession $session, Transition\ItemFrameDropItemPacket $packet) : array{
		return [
			self::createAction(PlayerAction::START_BREAK, $packet->blockPosition, 0),
			self::createAction(PlayerAction::ABORT_BREAK, $packet->blockPosition, 0)
		];
	}

	/** @return list<Packet\Packet> */
	private function convertBlockPick(TransitionSession $session, Transition\BlockPickRequestPacket $packet) : array{
		$result = new Packet\BlockPickRequestPacket();
		$result->blockPosition = $packet->blockPosition;
		$result->addUserData = false;
		$result->hotbarSlot = $packet->hotbarSlot;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertMapRequest(TransitionSession $session, Transition\MapInfoRequestPacket $packet) : array{
		$result = new Packet\MapInfoRequestPacket();
		$result->mapId = $packet->mapId;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertHeldItem(TransitionSession $session, Transition\MobEquipmentPacket $packet) : array{
		if($packet->windowId !== 0 || $packet->hotbarSlot < 0 || $packet->hotbarSlot >= self::HOTBAR_SIZE){
			return [];
		}
		$session->hotbarSlot = $packet->hotbarSlot;
		$isEmpty = $session->protocol < ProtocolVersion::SUB_CHUNKS ? in_array($packet->inventorySlot, self::NO_SLOTS_OLDEST, true) : $packet->inventorySlot < self::HOTBAR_SIZE || $packet->inventorySlot === self::NO_SLOT;
		return [self::createHeldItem($packet->hotbarSlot, $isEmpty ? self::NO_SLOT : $packet->inventorySlot - self::HOTBAR_SIZE, $packet->item)];
	}

	private static function createHeldItem(int $hotbarSlot, int $inventorySlot, ItemStack $item) : Packet\MobEquipmentPacket{
		$result = new Packet\MobEquipmentPacket();
		$result->actorRuntimeId = 0;
		$result->item = self::wrap($item);
		$result->inventorySlot = $inventorySlot & self::NO_SLOT;
		$result->hotbarSlot = $hotbarSlot;
		return $result;
	}

	/** @return list<Packet\Packet> */
	private function convertClose(TransitionSession $session, Transition\ContainerClosePacket $packet) : array{
		$result = new Packet\ContainerClosePacket();
		$result->windowId = $session->craftingWindowId !== -1 ? $session->craftingWindowId : $packet->windowId;
		$session->craftingWindowId = -1;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertSlot(TransitionSession $session, Transition\ContainerSetSlotPacket $packet) : array{
		if($packet->windowId === self::HOTBAR_LINK_WINDOW){
			if($packet->hotbarSlot < 0 || $packet->hotbarSlot >= self::HOTBAR_SIZE || $packet->slot < self::HOTBAR_SIZE){
				return [];
			}
			return [
				self::createHeldItem($packet->hotbarSlot, $packet->slot - self::HOTBAR_SIZE, self::air()),
				self::createHeldItem($session->hotbarSlot, self::NO_SLOT, self::air())
			];
		}
		return [self::createTransaction(new NormalTransactionData([
			new NetworkInventoryAction(InventoryActionSourceType::CONTAINER, $packet->windowId, null, $packet->slot, self::wrap(self::air()), self::wrap($packet->item))
		]))];
	}

	/** @return list<Packet\Packet> */
	private function convertDrop(TransitionSession $session, Transition\DropItemPacket $packet) : array{
		if($packet->item->id === 0){
			return []; //sent for every slot of a crafting grid that is closed
		}
		return [self::createTransaction(new NormalTransactionData([
			new NetworkInventoryAction(InventoryActionSourceType::WORLD, null, 0, 0, self::wrap(self::air()), self::wrap($packet->item))
		]))];
	}

	/** @return list<Packet\Packet> */
	private function convertCrafting(TransitionSession $session, Transition\CraftingEventPacket $packet) : array{
		$output = $packet->output[0] ?? null;
		if($output === null || $output->id === 0){
			return [];
		}
		return [self::createTransaction(new NormalTransactionData([
			new NetworkInventoryAction(InventoryActionSourceType::TODO, OlderClientTransactions::WINDOW_CRAFTING_RESULT, null, 0, self::wrap($output), self::wrap(self::air()))
		]))];
	}
}