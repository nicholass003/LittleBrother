<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v2168;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPacketEntryCommon;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPacketEntryWithCache;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPacketEntryWithoutCache;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPosition;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\SubChunkPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

/**
 * v2168: fixed-int base position, a varint entry count and a per-entry optional blob hash.
 */
class SubChunkCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : SubChunkPacket{
        $pk = new SubChunkPacket();
        $pk->cacheEnabled = CodecHelper::readBool($in);
        $pk->dimension = VarInt::readSignedInt($in);
        $pk->baseSubChunkPosition = $codec->get(SubChunkPosition::class)->read($in, $codec, true);

        $pk->entries = CodecHelper::readList($in, function(ByteBufferReader $in) use ($codec) : SubChunkPacketEntryWithCache|SubChunkPacketEntryWithoutCache{
            $common = $codec->read(SubChunkPacketEntryCommon::class, $in);
            $hash = CodecHelper::readOptional($in, LE::readUnsignedLong(...));
            return $hash !== null ? new SubChunkPacketEntryWithCache($common, $hash) : new SubChunkPacketEntryWithoutCache($common);
        });

        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof SubChunkPacket);
        CodecHelper::writeBool($out, $pk->cacheEnabled);
        VarInt::writeSignedInt($out, $pk->dimension);
        $codec->get(SubChunkPosition::class)->write($out, $pk->baseSubChunkPosition, $codec, true);

        CodecHelper::writeList($out, $pk->entries, function(ByteBufferWriter $out, SubChunkPacketEntryWithCache|SubChunkPacketEntryWithoutCache $entry) use ($codec) : void{
            $codec->write(SubChunkPacketEntryCommon::class, $out, $entry->base);
            CodecHelper::writeOptional($out, $entry instanceof SubChunkPacketEntryWithCache ? $entry->usedBlobHash : null, LE::writeUnsignedLong(...));
        });
    }
}