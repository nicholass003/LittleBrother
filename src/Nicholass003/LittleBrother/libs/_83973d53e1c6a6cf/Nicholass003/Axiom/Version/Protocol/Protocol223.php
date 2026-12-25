<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v223\GuiDataPickItemCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v223\LevelSoundEventV1Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v223\Serializer\LevelSettingsDataSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v223\UpdateBlockCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\LevelSettingsData;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\GuiDataPickItemPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\LabTablePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\LevelSoundEventV1Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\RemoveObjectivePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\SetDisplayObjectivePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\SetScorePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\UpdateBlockPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\UpdateBlockSyncedPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol223 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol261::buildCodecType()->fork();
        $codec->override(LevelSettingsData::class, new LevelSettingsDataSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol261::build()->fork(ProtocolVersion::v223, $mc?->__toString() ?? "1.2.13")
            ->remove(LabTablePacket::ID)
            ->remove(RemoveObjectivePacket::ID)
            ->remove(SetDisplayObjectivePacket::ID)
            ->remove(SetScorePacket::ID)
            ->remove(UpdateBlockSyncedPacket::ID)
            ->override(GuiDataPickItemPacket::ID, new GuiDataPickItemCodec())
            ->override(LevelSoundEventV1Packet::ID, new LevelSoundEventV1Codec())
            ->override(UpdateBlockPacket::ID, new UpdateBlockCodec())
            ->overrideCodecType(self::buildCodecType());
    }
}