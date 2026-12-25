<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v545\AdventureSettingsCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v545\NetworkSettingsCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v545\Serializer\Inventory\StackRequest\ItemStackRequestSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v545\Serializer\Recipe\RecipeIngredientSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v545\StructureBlockUpdateCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\ItemStackRequest;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\RecipeIngredient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\AdventureSettingsPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\GameTestRequestPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\GameTestResultsPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\NetworkSettingsPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\RequestNetworkSettingsPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ServerStatsPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\StructureBlockUpdatePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol545 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol554::buildCodecType()->fork();
        $codec->override(RecipeIngredient::class, new RecipeIngredientSerializer());
        $codec->override(ItemStackRequest::class, new ItemStackRequestSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol554::build()->fork(ProtocolVersion::v545, $mc?->__toString() ?? "1.19.21")
            ->remove(ServerStatsPacket::ID)
            ->remove(RequestNetworkSettingsPacket::ID)
            ->remove(GameTestRequestPacket::ID)
            ->remove(GameTestResultsPacket::ID)
            ->register(AdventureSettingsPacket::ID, new AdventureSettingsCodec())
            ->override(NetworkSettingsPacket::ID, new NetworkSettingsCodec())
            ->override(StructureBlockUpdatePacket::ID, new StructureBlockUpdateCodec())
            ->overrideCodecType(self::buildCodecType());
    }
}