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

use Nicholass003\LittleBrother\Legacy\World\ChangeWatcher;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\NetworkSession;

final class Connection{
	public ?NetworkSession $session = null;
	public bool $chunkRadiusRequested = false;
	public bool $spawnConfirmed = false;
	/** @var \Generator<int, \Nicholass003\Axiom\Packet\Packet>|null join packets still to be sent */
	public ?\Generator $join = null;
	/** @var int[] receipts the session waits for */
	public array $pendingReceipts = [];
	public ?Vector3 $forcedPosition = null;
	public int $outdatedMoves = 0;
	public ?Vector3 $lastPosition = null;
	public int $health = 20;
	public ?float $deadSince = null;
	public bool $respawnRequested = false;
	public ?float $usingSince = null;
	public bool $swung = false;
	/** @var array<int, array{uuid: string, position: float[], flags: int, skin: \pocketmine\entity\Skin, nameTag: string, held: \Nicholass003\Axiom\Data\Type\Legacy\ItemStack, armor: \Nicholass003\Axiom\Data\Type\Legacy\ItemStack[]}> other players the client knows, by entity ID */
	public array $visiblePlayers = [];
	/** @var array<int, true> chunk hashes the client has */
	public array $sentChunks = [];
	public ?int $worldId = null;
	/** @var float[] when the last chat lines were accepted */
	public array $chatTimes = [];
	public ?ChangeWatcher $watcher = null;
	/** @var \Nicholass003\Axiom\Data\Type\Legacy\ItemStack[] what the client was told about its inventory */
	public array $inventory = [];
	/** @var \Nicholass003\Axiom\Data\Type\Legacy\ItemStack[] helmet, chestplate, leggings and boots as the client knows them */
	public array $armor = [];
	public int $heldSlot = 0;
	public bool $resyncInventory = false;
	/** @var array{window: int, inventory: \pocketmine\inventory\Inventory, items: \Nicholass003\Axiom\Data\Type\Legacy\ItemStack[], data: int[]}|null */
	public ?array $container = null;
	/** @var array<string, array{int, int, \Nicholass003\Axiom\Data\Type\Legacy\ItemStack}> slots the client changed, waiting to turn into a move */
	public array $transaction = [];
	public ?float $transactionStarted = null;
	/** @var array<int, array{pose: float[], health: int, dead: bool}> creatures the client knows, by entity ID */
	public array $mobs = [];
	/** @var array<int, array{position: float[], count: int}> items on the ground the client knows, by entity ID */
	public array $drops = [];

	public function __construct(
		public readonly string $ip,
		public readonly int $port
	){}
}
