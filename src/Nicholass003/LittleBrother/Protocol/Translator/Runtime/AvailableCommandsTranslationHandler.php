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

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Command\CommandOverloadRawData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Command\CommandParameterRawData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Command\CommandRawData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\AvailableCommandsPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Protocol\Translator\RuntimePacketHandler;
use pocketmine\network\mcpe\protocol\AvailableCommandsPacket as ServerCommands;
use function array_map;
use function assert;

final class AvailableCommandsTranslationHandler implements RuntimePacketHandler{

	private const TYPE_MASK = 0xffff;

	//first protocol => server type => client type
	private const TYPES = [
		ProtocolVersion::BE_1_19_80 => [
			ServerCommands::ARG_TYPE_INT => 1,
			ServerCommands::ARG_TYPE_FLOAT => 3,
			ServerCommands::ARG_TYPE_VALUE => 4,
			ServerCommands::ARG_TYPE_WILDCARD_INT => 5,
			ServerCommands::ARG_TYPE_OPERATOR => 6,
			ServerCommands::ARG_TYPE_COMPARE_OPERATOR => 7,
			ServerCommands::ARG_TYPE_TARGET => 8,
			ServerCommands::ARG_TYPE_WILDCARD_TARGET => 10,
			ServerCommands::ARG_TYPE_FILEPATH => 17,
			ServerCommands::ARG_TYPE_FULL_INTEGER_RANGE => 23,
			ServerCommands::ARG_TYPE_EQUIPMENT_SLOT => 43,
			ServerCommands::ARG_TYPE_STRING => 44,
			ServerCommands::ARG_TYPE_INT_POSITION => 52,
			ServerCommands::ARG_TYPE_POSITION => 53,
			ServerCommands::ARG_TYPE_MESSAGE => 55,
			ServerCommands::ARG_TYPE_RAWTEXT => 58,
			ServerCommands::ARG_TYPE_JSON => 62,
			ServerCommands::ARG_TYPE_BLOCK_STATES => 71,
			ServerCommands::ARG_TYPE_COMMAND => 74
		],
		ProtocolVersion::BE_1_19_0 => [
			ServerCommands::ARG_TYPE_INT => 1,
			ServerCommands::ARG_TYPE_FLOAT => 3,
			ServerCommands::ARG_TYPE_VALUE => 4,
			ServerCommands::ARG_TYPE_WILDCARD_INT => 5,
			ServerCommands::ARG_TYPE_OPERATOR => 6,
			ServerCommands::ARG_TYPE_COMPARE_OPERATOR => 7,
			ServerCommands::ARG_TYPE_TARGET => 8,
			ServerCommands::ARG_TYPE_WILDCARD_TARGET => 10,
			ServerCommands::ARG_TYPE_FILEPATH => 17,
			ServerCommands::ARG_TYPE_FULL_INTEGER_RANGE => 23,
			ServerCommands::ARG_TYPE_EQUIPMENT_SLOT => 38,
			ServerCommands::ARG_TYPE_STRING => 39,
			ServerCommands::ARG_TYPE_INT_POSITION => 47,
			ServerCommands::ARG_TYPE_POSITION => 48,
			ServerCommands::ARG_TYPE_MESSAGE => 51,
			ServerCommands::ARG_TYPE_RAWTEXT => 53,
			ServerCommands::ARG_TYPE_JSON => 57,
			ServerCommands::ARG_TYPE_BLOCK_STATES => 67,
			ServerCommands::ARG_TYPE_COMMAND => 70
		],
		ProtocolVersion::BE_1_18_30 => [
			ServerCommands::ARG_TYPE_INT => 1,
			ServerCommands::ARG_TYPE_FLOAT => 3,
			ServerCommands::ARG_TYPE_VALUE => 4,
			ServerCommands::ARG_TYPE_WILDCARD_INT => 5,
			ServerCommands::ARG_TYPE_OPERATOR => 6,
			ServerCommands::ARG_TYPE_TARGET => 7,
			ServerCommands::ARG_TYPE_WILDCARD_TARGET => 9,
			ServerCommands::ARG_TYPE_FILEPATH => 16,
			ServerCommands::ARG_TYPE_EQUIPMENT_SLOT => 37,
			ServerCommands::ARG_TYPE_STRING => 38,
			ServerCommands::ARG_TYPE_INT_POSITION => 46,
			ServerCommands::ARG_TYPE_POSITION => 47,
			ServerCommands::ARG_TYPE_MESSAGE => 50,
			ServerCommands::ARG_TYPE_RAWTEXT => 52,
			ServerCommands::ARG_TYPE_JSON => 56,
			ServerCommands::ARG_TYPE_BLOCK_STATES => 66,
			ServerCommands::ARG_TYPE_COMMAND => 69
		],
		ProtocolVersion::BE_1_16_210 => [
			ServerCommands::ARG_TYPE_INT => 1,
			ServerCommands::ARG_TYPE_FLOAT => 3,
			ServerCommands::ARG_TYPE_VALUE => 4,
			ServerCommands::ARG_TYPE_WILDCARD_INT => 5,
			ServerCommands::ARG_TYPE_OPERATOR => 6,
			ServerCommands::ARG_TYPE_TARGET => 7,
			ServerCommands::ARG_TYPE_WILDCARD_TARGET => 9,
			ServerCommands::ARG_TYPE_FILEPATH => 16,
			ServerCommands::ARG_TYPE_STRING => 32,
			ServerCommands::ARG_TYPE_INT_POSITION => 40,
			ServerCommands::ARG_TYPE_POSITION => 41,
			ServerCommands::ARG_TYPE_MESSAGE => 44,
			ServerCommands::ARG_TYPE_RAWTEXT => 46,
			ServerCommands::ARG_TYPE_JSON => 50,
			ServerCommands::ARG_TYPE_BLOCK_STATES => 60,
			ServerCommands::ARG_TYPE_COMMAND => 63
		],
		ProtocolVersion::BE_1_16_100 => [
			ServerCommands::ARG_TYPE_INT => 1,
			ServerCommands::ARG_TYPE_FLOAT => 2,
			ServerCommands::ARG_TYPE_VALUE => 3,
			ServerCommands::ARG_TYPE_WILDCARD_INT => 4,
			ServerCommands::ARG_TYPE_OPERATOR => 5,
			ServerCommands::ARG_TYPE_TARGET => 6,
			ServerCommands::ARG_TYPE_WILDCARD_TARGET => 8,
			ServerCommands::ARG_TYPE_FILEPATH => 15,
			ServerCommands::ARG_TYPE_STRING => 31,
			ServerCommands::ARG_TYPE_INT_POSITION => 39,
			ServerCommands::ARG_TYPE_POSITION => 40,
			ServerCommands::ARG_TYPE_MESSAGE => 43,
			ServerCommands::ARG_TYPE_RAWTEXT => 45,
			ServerCommands::ARG_TYPE_JSON => 49,
			ServerCommands::ARG_TYPE_COMMAND => 56
		],
		ProtocolVersion::BE_1_13_0 => [
			ServerCommands::ARG_TYPE_INT => 1,
			ServerCommands::ARG_TYPE_FLOAT => 2,
			ServerCommands::ARG_TYPE_VALUE => 3,
			ServerCommands::ARG_TYPE_WILDCARD_INT => 4,
			ServerCommands::ARG_TYPE_OPERATOR => 5,
			ServerCommands::ARG_TYPE_TARGET => 6,
			ServerCommands::ARG_TYPE_WILDCARD_TARGET => 7,
			ServerCommands::ARG_TYPE_FILEPATH => 14,
			ServerCommands::ARG_TYPE_STRING => 29,
			ServerCommands::ARG_TYPE_INT_POSITION => 37,
			ServerCommands::ARG_TYPE_POSITION => 38,
			ServerCommands::ARG_TYPE_MESSAGE => 41,
			ServerCommands::ARG_TYPE_RAWTEXT => 43,
			ServerCommands::ARG_TYPE_JSON => 47,
			ServerCommands::ARG_TYPE_COMMAND => 54
		],
		ProtocolVersion::BE_1_11_0 => [
			ServerCommands::ARG_TYPE_INT => 1,
			ServerCommands::ARG_TYPE_FLOAT => 2,
			ServerCommands::ARG_TYPE_VALUE => 3,
			ServerCommands::ARG_TYPE_WILDCARD_INT => 4,
			ServerCommands::ARG_TYPE_OPERATOR => 5,
			ServerCommands::ARG_TYPE_TARGET => 6,
			ServerCommands::ARG_TYPE_WILDCARD_TARGET => 6,
			ServerCommands::ARG_TYPE_FILEPATH => 14,
			ServerCommands::ARG_TYPE_STRING => 27,
			ServerCommands::ARG_TYPE_INT_POSITION => 29,
			ServerCommands::ARG_TYPE_POSITION => 29,
			ServerCommands::ARG_TYPE_MESSAGE => 32,
			ServerCommands::ARG_TYPE_RAWTEXT => 34,
			ServerCommands::ARG_TYPE_JSON => 37,
			ServerCommands::ARG_TYPE_COMMAND => 44
		],
		ProtocolVersion::BE_1_4_0 => [
			ServerCommands::ARG_TYPE_INT => 1,
			ServerCommands::ARG_TYPE_FLOAT => 2,
			ServerCommands::ARG_TYPE_VALUE => 3,
			ServerCommands::ARG_TYPE_WILDCARD_INT => 4,
			ServerCommands::ARG_TYPE_TARGET => 5,
			ServerCommands::ARG_TYPE_WILDCARD_TARGET => 6,
			ServerCommands::ARG_TYPE_STRING => 15,
			ServerCommands::ARG_TYPE_INT_POSITION => 16,
			ServerCommands::ARG_TYPE_POSITION => 16,
			ServerCommands::ARG_TYPE_MESSAGE => 19,
			ServerCommands::ARG_TYPE_RAWTEXT => 21,
			ServerCommands::ARG_TYPE_JSON => 24,
			ServerCommands::ARG_TYPE_COMMAND => 31
		],
		ProtocolVersion::BE_1_2_0 => [
			ServerCommands::ARG_TYPE_INT => 1,
			ServerCommands::ARG_TYPE_FLOAT => 2,
			ServerCommands::ARG_TYPE_VALUE => 3,
			ServerCommands::ARG_TYPE_WILDCARD_INT => 1,
			ServerCommands::ARG_TYPE_TARGET => 4,
			ServerCommands::ARG_TYPE_WILDCARD_TARGET => 4,
			ServerCommands::ARG_TYPE_STRING => 13,
			ServerCommands::ARG_TYPE_INT_POSITION => 14,
			ServerCommands::ARG_TYPE_POSITION => 14,
			ServerCommands::ARG_TYPE_MESSAGE => 17,
			ServerCommands::ARG_TYPE_RAWTEXT => 19,
			ServerCommands::ARG_TYPE_JSON => 22,
			ServerCommands::ARG_TYPE_COMMAND => 29
		]
	];

	public function translate(int $protocol, Packet $packet, bool $inbound) : void{
		assert($packet instanceof AvailableCommandsPacket);
		if($protocol >= ProtocolVersion::COMMAND_TYPES){
			return;
		}
		foreach(self::TYPES as $firstProtocol => $types){
			if($protocol >= $firstProtocol){
				$packet->commandData = array_map(fn(CommandRawData $command) => $this->translateCommand($command, $types), $packet->commandData);
				return;
			}
		}
	}

	/** @param array<int, int> $types */
	private function translateCommand(CommandRawData $command, array $types) : CommandRawData{
		return new CommandRawData(
			$command->name,
			$command->description,
			$command->flags,
			$command->permission,
			$command->aliasEnumIndex,
			$command->chainedSubCommandDataIndexes,
			array_map(static fn(CommandOverloadRawData $overload) => new CommandOverloadRawData(
				$overload->chaining,
				array_map(static fn(CommandParameterRawData $parameter) => new CommandParameterRawData(
					$parameter->name,
					self::translateType($parameter->typeInfo, $types),
					$parameter->optional,
					$parameter->flags
				), $overload->parameters)
			), $command->overloads)
		);
	}

	/** @param array<int, int> $types */
	private static function translateType(int $typeInfo, array $types) : int{
		if(($typeInfo & ~self::TYPE_MASK) !== ServerCommands::ARG_FLAG_VALID){
			return $typeInfo; //index of an enum or a postfix
		}
		return ServerCommands::ARG_FLAG_VALID | ($types[$typeInfo & self::TYPE_MASK] ?? $types[ServerCommands::ARG_TYPE_STRING]);
	}
}