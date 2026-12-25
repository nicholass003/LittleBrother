<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v475;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPosition;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPositionOffset;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\SubChunkRequestPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use function count;

class SubChunkRequestCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : SubChunkRequestPacket{
        $pk = new SubChunkRequestPacket();
        $pk->dimension = VarInt::readSignedInt($in);
        $pk->basePosition = $codec->read(SubChunkPosition::class, $in);
        $pk->entries[] = new SubChunkPositionOffset(0, 0, 0);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof SubChunkRequestPacket);
        if(count($pk->entries) !== 1){
            throw new \InvalidArgumentException("Protocols below 486 hold exactly one sub chunk per packet, got " . count($pk->entries));
        }
        $offset = $pk->entries[0];
        VarInt::writeSignedInt($out, $pk->dimension);
        $codec->write(SubChunkPosition::class, $out, new SubChunkPosition(
            x: $pk->basePosition->x + $offset->xOffset,
            y: $pk->basePosition->y + $offset->yOffset,
            z: $pk->basePosition->z + $offset->zOffset
        ));
    }
}