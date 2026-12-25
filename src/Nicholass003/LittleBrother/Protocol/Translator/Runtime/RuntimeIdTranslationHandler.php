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

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Convert\Block\RuntimeBlockMapper;
use Nicholass003\LittleBrother\Convert\Item\ItemDamage;
use Nicholass003\LittleBrother\Convert\Item\ItemTableManager;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Protocol\Translator\RuntimePacketHandler;

abstract class RuntimeIdTranslationHandler implements RuntimePacketHandler{

	private const NO_BLOCK = 0;

	public function __construct(
		protected RuntimeBlockMapper $blockMapper,
		protected ItemTableManager $itemTables
	){}

	/**
	 * @param int    $protocol The target protocol version.
	 * @param Packet $packet   The packet to handle.
	 * @param bool   $inbound  True for inbound (client->server), false for outbound (server->client).
	 */
	abstract public function translate(int $protocol, Packet $packet, bool $inbound) : void;

	/**
	 * Translates a block runtime ID.
	 *
	 * @param int  $blockRuntimeId The block runtime ID to translate.
	 * @param int  $protocol       The target protocol version.
	 * @param bool $inbound        True for inbound (client->server), false for outbound (server->client).
	 * @return int The translated block runtime ID.
	 */
	protected function translateBlockId(int $blockRuntimeId, int $protocol, bool $inbound) : int{
		return $inbound ? $this->blockMapper->clientToServer($protocol, $blockRuntimeId) : $this->blockMapper->serverToClient($protocol, $blockRuntimeId);
	}

	protected function translateBlockData(int $blockRuntimeId, int $protocol) : int{
		if($protocol >= ProtocolVersion::BLOCK_RUNTIME_IDS){
			return $this->blockMapper->serverToClient($protocol, $blockRuntimeId);
		}
		[$id, $meta] = $this->blockMapper->serverToLegacy($protocol, $blockRuntimeId);
		return $id | ($meta << 8);
	}

	protected function translateItemStack(ItemStack $stack, int $protocol, bool $inbound) : ItemStack{
		$table = $this->itemTables->get($protocol);
		$serverId = $inbound && $table !== null ? $table->clientToServer($stack->id, $stack->meta)[0] : $stack->id;
		//0 is a block of its own as well
		$translateBlockId = fn(int $blockRuntimeId) : int => $blockRuntimeId === self::NO_BLOCK && !$this->itemTables->isBlockItem($serverId) ?
			self::NO_BLOCK :
			$this->translateBlockId($blockRuntimeId, $protocol, $inbound);
		if($table !== null){
			$translated = $table->translateStack($stack, $inbound, $translateBlockId, $this->itemTables->getPlaceholderBlockId($protocol));
			if($protocol < ProtocolVersion::ITEM_DAMAGE_TAG && $this->itemTables->isDurable($serverId)){
				$translated = $inbound ? ItemDamage::toTag($translated) : ($table->isKnown($serverId) ? ItemDamage::toMeta($translated) : $translated);
			}
			if(!$inbound || $protocol >= ProtocolVersion::ITEM_BLOCK_IDS){
				return $translated;
			}
			return new ItemStack(
				$translated->id,
				$translated->meta,
				$translated->count,
				$this->itemTables->getServerBlockId($translated->id, $translated->meta) ?? self::NO_BLOCK,
				$translated->rawExtraData
			);
		}
		return new ItemStack(
			$stack->id,
			$stack->meta,
			$stack->count,
			$translateBlockId($stack->blockRuntimeId),
			$stack->rawExtraData
		);
	}
}