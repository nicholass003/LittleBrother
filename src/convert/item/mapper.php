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

namespace Nicholass003\LittleBrother\Convert\Item;

use Nicholass003\LittleBrother\Convert\BedrockDataManager;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use function in_array;

final class ItemRuntimeIdMapper{

	/** @var ItemRuntimeIdTranslator[] key = clientProtocol */
	private array $translators = [];

	private ?ItemStateDictionary $serverDict = null;

	public function __construct(
		private BedrockDataManager $manager
	){}

	public function get(int $protocol) : ?ItemRuntimeIdTranslator{
		if($protocol === ProtocolInfo::CURRENT_PROTOCOL || !in_array($protocol, ProtocolVersion::SUPPORTED_PROTOCOLS, true) || in_array($protocol, ProtocolVersion::LEGACY_PROTOCOLS, true)){
			return null;
		}
		$protocol = ProtocolVersion::PARENT_PROTOCOLS[$protocol] ?? $protocol;
		return $this->translators[$protocol] ??= new ItemRuntimeIdTranslator(
			$this->serverDict ??= new ItemStateDictionary($this->manager->get(ProtocolInfo::CURRENT_PROTOCOL)->requiredItemList()),
			new ItemStateDictionary($this->manager->get($protocol)->requiredItemList())
		);
	}
}
