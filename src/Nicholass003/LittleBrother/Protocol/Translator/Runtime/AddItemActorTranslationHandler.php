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

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\AddItemActorPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Convert\ActorMetadataTranslator;
use Nicholass003\LittleBrother\Convert\Block\RuntimeBlockMapper;
use Nicholass003\LittleBrother\Convert\Item\ItemTableManager;
use function assert;

class AddItemActorTranslationHandler extends ItemStackWrapperTranslationHandler{

	public function __construct(
		RuntimeBlockMapper $blockMapper,
		ItemTableManager $itemTables,
		private ActorMetadataTranslator $metadataTranslator
	){
		parent::__construct($blockMapper, $itemTables);
	}

	public function translate(int $protocol, Packet $packet, bool $inbound) : void{
		assert($packet instanceof AddItemActorPacket);

		$packet->item = $this->translateWrapper($packet->item, $protocol, $inbound);
		if(!$inbound){
			$packet->metadata = $this->metadataTranslator->serverToClient($protocol, $packet->metadata);
		}
	}
}