<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v622\CraftingEventCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v622\ShowStoreOfferCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\CraftingEventPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\PlayerToggleCrafterSlotRequestPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ServerPlayerPostMovePositionPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\SetPlayerInventoryOptionsPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ShowStoreOfferPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol622 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        return Protocol630::buildCodecType()->fork();
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol630::build()->fork(ProtocolVersion::v622, $mc?->__toString() ?? "1.20.40")
            ->remove(PlayerToggleCrafterSlotRequestPacket::ID)
            ->remove(SetPlayerInventoryOptionsPacket::ID)
            ->remove(ServerPlayerPostMovePositionPacket::ID)
            ->register(CraftingEventPacket::ID, new CraftingEventCodec())
            ->override(ShowStoreOfferPacket::ID, new ShowStoreOfferCodec());
    }
}