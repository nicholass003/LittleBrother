<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v554\AddActorCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v554\AddPlayerCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v554\Serializer\Inventory\StackRequest\CraftRecipeAutoStackRequestActionSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v554\SetActorDataCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftRecipeAutoStackRequestAction;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\AddActorPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\AddPlayerPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\SetActorDataPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol554 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol557::buildCodecType()->fork();
        $codec->override(CraftRecipeAutoStackRequestAction::class, new CraftRecipeAutoStackRequestActionSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol557::build()->fork(ProtocolVersion::v554, $mc?->__toString() ?? "1.19.30")
            ->override(AddActorPacket::ID, new AddActorCodec())
            ->override(AddPlayerPacket::ID, new AddPlayerCodec())
            ->override(SetActorDataPacket::ID, new SetActorDataCodec())
            ->overrideCodecType(self::buildCodecType());
    }
}