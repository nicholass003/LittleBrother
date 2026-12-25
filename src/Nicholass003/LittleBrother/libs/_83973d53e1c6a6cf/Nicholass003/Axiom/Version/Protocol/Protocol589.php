<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v589\AvailableCommandsCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v589\ClientCheatAbilityCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v589\ScriptCustomEventCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v589\Serializer\Command\CommandDataSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v589\Serializer\Command\CommandOverloadSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Command\CommandOverloadRawData;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Command\CommandRawData;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\AgentAnimationPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\AvailableCommandsPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\ClientCheatAbilityPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\ScriptCustomEventPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol589 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol594::buildCodecType()->fork();
        $codec->override(CommandRawData::class, new CommandDataSerializer());
        $codec->override(CommandOverloadRawData::class, new CommandOverloadSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol594::build()->fork(ProtocolVersion::v589, $mc?->__toString() ?? "1.20.0")
            ->remove(AgentAnimationPacket::ID)
            ->register(ClientCheatAbilityPacket::ID, new ClientCheatAbilityCodec())
            ->register(ScriptCustomEventPacket::ID, new ScriptCustomEventCodec())
            ->override(AvailableCommandsPacket::ID, new AvailableCommandsCodec())
            ->overrideCodecType(self::buildCodecType());
    }
}