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

namespace Nicholass003\LittleBrother\Convert\Block;

use Nicholass003\LittleBrother\Convert\BiomeTranslator;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Utils\Debugger;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\block\Block;
use pocketmine\errorhandler\ErrorToExceptionHandler;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\serializer\ChunkSerializer;
use pocketmine\world\format\PalettedBlockArray;
use function chr;
use function dechex;
use function intdiv;
use function pack;
use function str_repeat;
use function substr;
use function unpack;
use const PHP_INT_MAX;

final class ChunkTranslator{

	private const COPY_PREVIOUS_BIOMES = 127;
	private const FLAT_BIOMES_SIZE = 256;
	private const SUB_CHUNK_VERSION_IDS = 0;
	private const SUB_CHUNK_VERSION_ONE_STORAGE = 1;
	private const BLOCKS_PER_SUB_CHUNK = 4096;

	private int $mappedCount = 0;
	private int $fallbackCount = 0;

	public function __construct(
		private RuntimeBlockMapper $blockMapper,
		private BiomeTranslator $biomeTranslator
	){}

	public function translateChunkOutbound(int $clientProtocol, string $data, int $subChunkCount, int $dimensionId) : string{
		if($data === ''){
			return $data;
		}

		$reader = new ByteBufferReader($data);
		$writer = new ByteBufferWriter();

		$translated = 0;
		$this->mappedCount = 0;
		$this->fallbackCount = 0;

		while($reader->getUnreadLength() > 0){
			if($subChunkCount !== PHP_INT_MAX && $translated >= $subChunkCount){
				break;
			}

			if(!$this->translateSubChunk($reader, $writer, $clientProtocol)){
				Debugger::debug("ChunkTranslator: subchunk $translated failed, flushing " . $reader->getUnreadLength() . " bytes raw");
				$writer->writeByteArray($reader->readByteArray($reader->getUnreadLength()));
				return $writer->getData();
			}

			$translated++;
		}

		if($clientProtocol >= ProtocolVersion::NEGATIVE_CHUNK_HEIGHT && $this->biomeTranslator->hasBiomeList($clientProtocol)){
			$this->translateBiomes($reader, $writer, $clientProtocol, $dimensionId);
		}

		if($clientProtocol < ProtocolVersion::SIGN_SIDES){
			$this->translateTiles($reader, $writer, $clientProtocol);
		}

		if($reader->getUnreadLength() > 0){
			$writer->writeByteArray($reader->readByteArray($reader->getUnreadLength()));
		}

		Debugger::debug("ChunkTranslator: protocol=$clientProtocol subchunks=$translated mapped={$this->mappedCount} fallback={$this->fallbackCount}");

		return $writer->getData();
	}

	private function translateTiles(ByteBufferReader $reader, ByteBufferWriter $writer, int $clientProtocol) : void{
		if($clientProtocol < ProtocolVersion::CHUNK_WITHOUT_HEIGHT_MAP){
			$writer->writeByteArray($reader->readByteArray(FlatChunkConverter::HEIGHT_MAP_SIZE));
		}
		if($clientProtocol < ProtocolVersion::NEGATIVE_CHUNK_HEIGHT){
			$writer->writeByteArray($reader->readByteArray(self::FLAT_BIOMES_SIZE));
		}
		$borderBlocks = Byte::readUnsigned($reader);
		Byte::writeUnsigned($writer, $borderBlocks);
		$writer->writeByteArray($reader->readByteArray($borderBlocks));
		if($clientProtocol < ProtocolVersion::CHUNK_WITHOUT_EXTRA_DATA){
			VarInt::writeSignedInt($writer, 0);
		}
		$writer->writeByteArray(SignTextTranslator::serverToClient($reader->readByteArray($reader->getUnreadLength())));
	}

	private function translateBiomes(ByteBufferReader $reader, ByteBufferWriter $writer, int $clientProtocol, int $dimensionId) : void{
		[$min, $max] = ChunkSerializer::getDimensionChunkBounds($dimensionId);
		for($y = $min; $y <= $max; $y++){
			$flags = Byte::readUnsigned($reader);
			Byte::writeUnsigned($writer, $flags);
			$bitsPerBlock = $flags >> 1;
			if($bitsPerBlock === self::COPY_PREVIOUS_BIOMES){
				continue;
			}

			$paletteSize = 1;
			if($bitsPerBlock !== 0){
				$writer->writeByteArray($reader->readByteArray(PalettedBlockArray::getExpectedWordArraySize($bitsPerBlock)));
				$paletteSize = VarInt::readSignedInt($reader);
				VarInt::writeSignedInt($writer, $paletteSize);
			}
			for($i = 0; $i < $paletteSize; $i++){
				VarInt::writeSignedInt($writer, $this->biomeTranslator->serverToClient($clientProtocol, VarInt::readSignedInt($reader)));
			}
		}
	}

	private function mapId(int $clientProtocol, int $runtimeId) : int{
		if($this->blockMapper->hasServerToClient($clientProtocol, $runtimeId)){
			$this->mappedCount++;
		}else{
			$this->fallbackCount++;
		}
		return $this->blockMapper->serverToClient($clientProtocol, $runtimeId);
	}

	private function translateSubChunk(ByteBufferReader $reader, ByteBufferWriter $writer, int $clientProtocol) : bool{
		if($reader->getUnreadLength() < 2){
			return false;
		}

		$version = Byte::readUnsigned($reader);
		if($clientProtocol < ProtocolVersion::MULTIPLE_BLOCK_STORAGES){
			return $this->translateToOneStorage($reader, $writer, $clientProtocol);
		}
		Byte::writeUnsigned($writer, $version);

		if($version === 9){
			if($reader->getUnreadLength() < 1) return false;
			Byte::writeSigned($writer, Byte::readSigned($reader));
		}

		$storageCount = Byte::readUnsigned($reader);
		Byte::writeUnsigned($writer, $storageCount);

		for($s = 0; $s < $storageCount; $s++){
			if(!$this->translateBlockStorage($reader, $writer, $clientProtocol)){
				return false;
			}
		}

		return true;
	}

	private function translateToOneStorage(ByteBufferReader $reader, ByteBufferWriter $writer, int $clientProtocol) : bool{
		$storageCount = Byte::readUnsigned($reader);
		$storage = new ByteBufferWriter();
		for($i = 0; $i < $storageCount; $i++){
			if(!$this->translateBlockStorage($reader, $i === 0 ? $storage : new ByteBufferWriter(), $clientProtocol)){
				return false;
			}
		}
		if($storageCount === 0){
			Byte::writeUnsigned($storage, (1 << 1) | 1);
			$storage->writeByteArray(str_repeat("\x00", PalettedBlockArray::getExpectedWordArraySize(1)));
			VarInt::writeSignedInt($storage, 1);
			VarInt::writeSignedInt($storage, $this->mapId($clientProtocol, TypeConverter::getInstance()->getBlockTranslator()->internalIdToNetworkId(Block::EMPTY_STATE_ID)));
		}
		if($clientProtocol >= ProtocolVersion::BLOCK_RUNTIME_IDS){
			Byte::writeUnsigned($writer, self::SUB_CHUNK_VERSION_ONE_STORAGE);
			$writer->writeByteArray($storage->getData());
		}else{
			Byte::writeUnsigned($writer, self::SUB_CHUNK_VERSION_IDS);
			$writer->writeByteArray(self::createIdsAndMetas(new ByteBufferReader($storage->getData()), $this->blockMapper->getLegacyIds($clientProtocol)));
		}
		return true;
	}

	/** @param list<array{int, int}> $legacyIds */
	private static function createIdsAndMetas(ByteBufferReader $storage, array $legacyIds) : string{
		$bitsPerBlock = Byte::readUnsigned($storage) >> 1;
		$words = $storage->readByteArray(PalettedBlockArray::getExpectedWordArraySize($bitsPerBlock));
		$paletteSize = VarInt::readSignedInt($storage);
		$idBytes = [];
		$metaDigits = [];
		for($i = 0; $i < $paletteSize; $i++){
			[$id, $meta] = $legacyIds[VarInt::readSignedInt($storage)];
			$idBytes[] = chr($id);
			$metaDigits[] = dechex($meta);
		}
		if($paletteSize === 1){
			$ids = str_repeat($idBytes[0], self::BLOCKS_PER_SUB_CHUNK);
			$metas = str_repeat($metaDigits[0], self::BLOCKS_PER_SUB_CHUNK);
		}else{
			$ids = $metas = "";
			$bitsPerWord = intdiv(32, $bitsPerBlock) * $bitsPerBlock;
			$mask = (1 << $bitsPerBlock) - 1;
			/** @var int $word */
			foreach(ErrorToExceptionHandler::trapAndRemoveFalse(static fn() => unpack("V*", $words)) as $word){
				for($shift = 0; $shift < $bitsPerWord; $shift += $bitsPerBlock){
					$index = ($word >> $shift) & $mask;
					$ids .= $idBytes[$index];
					$metas .= $metaDigits[$index];
				}
			}
		}
		return substr($ids, 0, self::BLOCKS_PER_SUB_CHUNK) . pack("h*", substr($metas, 0, self::BLOCKS_PER_SUB_CHUNK));
	}

	private function translateBlockStorage(ByteBufferReader $reader,  ByteBufferWriter $writer,int $clientProtocol) : bool{
		if($reader->getUnreadLength() < 1) return false;

		$flags = Byte::readUnsigned($reader);
		$bitsPerBlock = $flags >> 1;
		$isRuntime = ($flags & 1) === 1;
		Byte::writeUnsigned($writer, $flags);

		$wordArraySize = PalettedBlockArray::getExpectedWordArraySize($bitsPerBlock);

		if($reader->getUnreadLength() < $wordArraySize){
			Debugger::log("ChunkTranslator: need $wordArraySize bytes for word array, have " . $reader->getUnreadLength());
			return false;
		}

		$writer->writeByteArray($reader->readByteArray($wordArraySize));

		if($bitsPerBlock === 0){
			if($reader->getUnreadLength() < 1) return false;
			$runtimeId = VarInt::readSignedInt($reader);
			$mapped = $isRuntime ? $this->mapId($clientProtocol, $runtimeId) : $runtimeId;
			VarInt::writeSignedInt($writer, $mapped);
			return true;
		}

		if($reader->getUnreadLength() < 1) return false;

		$paletteSize = VarInt::readSignedInt($reader);

		if($paletteSize < 0 || $paletteSize > 4096){
			Debugger::log("ChunkTranslator: bad paletteSize $paletteSize");
			return false;
		}

		VarInt::writeSignedInt($writer, $paletteSize);

		for($i = 0; $i < $paletteSize; $i++){
			if($reader->getUnreadLength() < 1) return false;
			$runtimeId = VarInt::readSignedInt($reader);
			$mapped = $isRuntime ? $this->mapId($clientProtocol, $runtimeId) : $runtimeId;
			VarInt::writeSignedInt($writer, $mapped);
		}

		return true;
	}
}
