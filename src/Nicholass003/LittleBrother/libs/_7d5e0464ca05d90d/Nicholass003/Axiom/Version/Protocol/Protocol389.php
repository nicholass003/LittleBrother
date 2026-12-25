<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v389\PlayerListCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v389\PlayerSkinCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v389\Serializer\Skin\SkinDataSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Skin\SkinData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\PlayerListPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\PlayerSkinPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol389 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol390::buildCodecType()->fork();
        $codec->override(SkinData::class, new SkinDataSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol390::build()->fork(ProtocolVersion::v389, $mc?->__toString() ?? "1.14.0")
            ->override(PlayerListPacket::ID, new PlayerListCodec())
            ->override(PlayerSkinPacket::ID, new PlayerSkinCodec())
            ->overrideCodecType(self::buildCodecType());
    }
}