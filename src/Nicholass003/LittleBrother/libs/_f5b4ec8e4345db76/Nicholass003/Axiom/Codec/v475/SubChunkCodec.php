<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v475;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPacketEntryCommon;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPacketEntryWithCache;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPacketEntryWithoutCache;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPacketHeightMapInfo;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPosition;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPositionOffset;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\SubChunkPacketHeightMapType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\SubChunkPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;
use function array_fill;
use function count;
use function in_array;
use function max;
use function min;

class SubChunkCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : SubChunkPacket{
        $pk = new SubChunkPacket();
        $pk->dimension = VarInt::readSignedInt($in);
        $pk->baseSubChunkPosition = $codec->read(SubChunkPosition::class, $in);
        $terrainData = CodecHelper::readString($in);
        $requestResult = VarInt::readSignedInt($in);
        $heightMap = match(Byte::readUnsigned($in)){
            SubChunkPacketHeightMapType::DATA->value => $codec->read(SubChunkPacketHeightMapInfo::class, $in),
            SubChunkPacketHeightMapType::ALL_TOO_HIGH->value => new SubChunkPacketHeightMapInfo(array_fill(0, 256, 16)),
            SubChunkPacketHeightMapType::ALL_TOO_LOW->value => new SubChunkPacketHeightMapInfo(array_fill(0, 256, -1)),
            default => null
        };
        $common = new SubChunkPacketEntryCommon(
            offset: new SubChunkPositionOffset(0, 0, 0),
            requestResult: $requestResult,
            terrainData: $terrainData,
            heightMap: $heightMap,
            renderHeightMap: null
        );
        $pk->cacheEnabled = CodecHelper::readBool($in);
        $pk->entries[] = $pk->cacheEnabled ? new SubChunkPacketEntryWithCache($common, LE::readUnsignedLong($in)) : new SubChunkPacketEntryWithoutCache($common);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof SubChunkPacket);
        if(count($pk->entries) !== 1){
            throw new \InvalidArgumentException("Protocols below 486 hold exactly one sub chunk per packet, got " . count($pk->entries));
        }
        $entry = $pk->entries[0];
        $offset = $entry->base->offset;
        VarInt::writeSignedInt($out, $pk->dimension);
        $codec->write(SubChunkPosition::class, $out, new SubChunkPosition(
            x: $pk->baseSubChunkPosition->x + $offset->xOffset,
            y: $pk->baseSubChunkPosition->y + $offset->yOffset,
            z: $pk->baseSubChunkPosition->z + $offset->zOffset
        ));
        CodecHelper::writeString($out, $entry->base->terrainData ?? "");
        VarInt::writeSignedInt($out, $entry->base->requestResult);
        $heightMap = $entry->base->heightMap;
        if($heightMap === null){
            $withoutData = [SubChunkPacketHeightMapType::ALL_TOO_HIGH->value, SubChunkPacketHeightMapType::ALL_TOO_LOW->value];
            Byte::writeUnsigned($out, in_array($entry->base->heightMapType, $withoutData, true) ? $entry->base->heightMapType : SubChunkPacketHeightMapType::NO_DATA->value);
        }elseif(max($heightMap->heights) < 0){
            Byte::writeUnsigned($out, SubChunkPacketHeightMapType::ALL_TOO_LOW->value);
        }elseif(min($heightMap->heights) > 15){
            Byte::writeUnsigned($out, SubChunkPacketHeightMapType::ALL_TOO_HIGH->value);
        }else{
            Byte::writeUnsigned($out, SubChunkPacketHeightMapType::DATA->value);
            $codec->write(SubChunkPacketHeightMapInfo::class, $out, $heightMap);
        }
        CodecHelper::writeBool($out, $pk->cacheEnabled);
        if($pk->cacheEnabled){
            LE::writeUnsignedLong($out, $entry instanceof SubChunkPacketEntryWithCache ? $entry->usedBlobHash : 0);
        }
    }
}