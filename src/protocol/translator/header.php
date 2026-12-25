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
namespace Nicholass003\LittleBrother\Protocol\Translator;

use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\DataPacket;

final class ClientPacketHeader{
	private const SUB_CLIENT_ID_MASK = 0x03;
	private const SENDER_SHIFT = 10;
	private const RECIPIENT_SHIFT = 12;

	private function __construct(){}

	public static function read(int $protocol, ByteBufferReader $in) : int{
		$header = VarInt::readUnsignedInt($in);
		if($protocol >= ProtocolVersion::SUB_CLIENT_IDS_IN_HEADER){
			return $header;
		}
		$sender = Byte::readUnsigned($in) & self::SUB_CLIENT_ID_MASK;
		$recipient = Byte::readUnsigned($in) & self::SUB_CLIENT_ID_MASK;
		return ($header & DataPacket::PID_MASK) | ($sender << self::SENDER_SHIFT) | ($recipient << self::RECIPIENT_SHIFT);
	}

	public static function write(int $protocol, ByteBufferWriter $out, int $header) : void{
		if($protocol >= ProtocolVersion::SUB_CLIENT_IDS_IN_HEADER){
			VarInt::writeUnsignedInt($out, $header);
			return;
		}
		VarInt::writeUnsignedInt($out, $header & DataPacket::PID_MASK);
		Byte::writeUnsigned($out, ($header >> self::SENDER_SHIFT) & self::SUB_CLIENT_ID_MASK);
		Byte::writeUnsigned($out, ($header >> self::RECIPIENT_SHIFT) & self::SUB_CLIENT_ID_MASK);
	}
}
