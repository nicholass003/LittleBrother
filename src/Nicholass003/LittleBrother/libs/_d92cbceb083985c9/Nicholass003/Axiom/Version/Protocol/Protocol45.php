<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v41\BatchCodec;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v45\RequestChunkRadiusCodec;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v45\Serializer\ItemStackSerializer;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\PacketIds;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Version\ProtocolVersion;

/**
 * 0.14.0.7. Compared with protocol 41 (PocketMine-MP bc3dca473 -> 05530bedc) the packet IDs are
 * unchanged. The only layout change is the length of item NBT, from big endian to little endian.
 * RequestChunkRadius is registered here, a real client of this version sends it.
 */
class Protocol45 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol41::buildCodecType()->fork();
        $codec->override(ItemStack::class, new ItemStackSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol41::build()->fork(ProtocolVersion::v45, $mc?->__toString() ?? "0.14.0")
            ->overrideCodecType(self::buildCodecType())
            ->override(PacketIds::BATCH, new BatchCodec(ProtocolVersion::v45))
            ->register(PacketIds::REQUEST_CHUNK_RADIUS, new RequestChunkRadiusCodec());
    }
}