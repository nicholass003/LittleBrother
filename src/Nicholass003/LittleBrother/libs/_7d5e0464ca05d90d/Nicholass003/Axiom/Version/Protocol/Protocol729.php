<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v729\InventoryContentCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v729\InventorySlotCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v729\MobEffectCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v729\PlayerAuthInputCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v729\ResourcePacksInfoCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v729\Serializer\Camera\CameraPresetSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v729\Serializer\Camera\CameraSetInstructionSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v729\Serializer\Recipe\ShapelessRecipeSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v729\Serializer\ResourcePack\ResourcePackCdnUrlSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v729\Serializer\ResourcePack\ResourcePackInfoEntrySerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v729\UpdatePlayerGameTypeCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Camera\CameraPreset;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Camera\CameraSetInstruction;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\ShapelessRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackCdnUrl;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackInfoEntry;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\InventoryContentPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\InventorySlotPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\MobEffectPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\MovementEffectPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\PlayerAuthInputPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\ResourcePacksInfoPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\SetMovementAuthorityPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\UpdatePlayerGameTypePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol729 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol748::buildCodecType()->fork();
        $codec->override(ResourcePackInfoEntry::class, new ResourcePackInfoEntrySerializer());
        $codec->override(CameraPreset::class, new CameraPresetSerializer());
        $codec->override(CameraSetInstruction::class, new CameraSetInstructionSerializer());
        $codec->override(ShapelessRecipe::class, new ShapelessRecipeSerializer());
        $codec->register(ResourcePackCdnUrl::class, new ResourcePackCdnUrlSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol748::build()->fork(ProtocolVersion::v729, $mc?->__toString() ?? "1.21.30")
            ->remove(MovementEffectPacket::ID)
            ->remove(SetMovementAuthorityPacket::ID)
            ->override(InventoryContentPacket::ID, new InventoryContentCodec())
            ->override(InventorySlotPacket::ID, new InventorySlotCodec())
            ->override(MobEffectPacket::ID, new MobEffectCodec())
            ->override(PlayerAuthInputPacket::ID, new PlayerAuthInputCodec())
            ->override(ResourcePacksInfoPacket::ID, new ResourcePacksInfoCodec())
            ->override(UpdatePlayerGameTypePacket::ID, new UpdatePlayerGameTypeCodec())
            ->overrideCodecType(self::buildCodecType());
    }
}