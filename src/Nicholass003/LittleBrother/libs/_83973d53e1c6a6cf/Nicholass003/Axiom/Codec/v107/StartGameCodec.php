<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v107;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\StartGamePacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class StartGameCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : StartGamePacket{
        $pk = new StartGamePacket();
        $pk->actorUniqueId = CodecHelper::readActorUniqueId($in);
        $pk->actorRuntimeId = CodecHelper::readActorRuntimeId($in);
        $pk->position = CodecHelper::readVec3($in);
        $pk->pitch = LE::readFloat($in);
        $pk->yaw = LE::readFloat($in);
        $pk->seed = VarInt::readSignedInt($in);
        $pk->dimension = VarInt::readSignedInt($in);
        $pk->generator = VarInt::readSignedInt($in);
        $pk->worldGamemode = VarInt::readSignedInt($in);
        $pk->playerGamemode = $pk->worldGamemode;
        $pk->difficulty = VarInt::readSignedInt($in);
        $pk->spawnPosition = CodecHelper::readBlockPosition($in);
        $pk->hasAchievementsDisabled = CodecHelper::readBool($in);
        $pk->dayCycleStopTime = VarInt::readSignedInt($in);
        $pk->eduMode = CodecHelper::readBool($in);
        $pk->rainLevel = LE::readFloat($in);
        $pk->lightningLevel = LE::readFloat($in);
        $pk->commandsEnabled = CodecHelper::readBool($in);
        $pk->isTexturePacksRequired = CodecHelper::readBool($in);
        $pk->levelId = CodecHelper::readString($in);
        $pk->worldName = CodecHelper::readString($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof StartGamePacket);
        CodecHelper::writeActorUniqueId($out, $pk->actorUniqueId);
        CodecHelper::writeActorRuntimeId($out, $pk->actorRuntimeId);
        CodecHelper::writeVec3($out, $pk->position);
        LE::writeFloat($out, $pk->pitch);
        LE::writeFloat($out, $pk->yaw);
        VarInt::writeSignedInt($out, $pk->seed);
        VarInt::writeSignedInt($out, $pk->dimension);
        VarInt::writeSignedInt($out, $pk->generator);
        VarInt::writeSignedInt($out, $pk->worldGamemode);
        VarInt::writeSignedInt($out, $pk->difficulty);
        CodecHelper::writeBlockPosition($out, $pk->spawnPosition);
        CodecHelper::writeBool($out, $pk->hasAchievementsDisabled);
        VarInt::writeSignedInt($out, $pk->dayCycleStopTime);
        CodecHelper::writeBool($out, $pk->eduMode);
        LE::writeFloat($out, $pk->rainLevel);
        LE::writeFloat($out, $pk->lightningLevel);
        CodecHelper::writeBool($out, $pk->commandsEnabled);
        CodecHelper::writeBool($out, $pk->isTexturePacksRequired);
        CodecHelper::writeString($out, $pk->levelId);
        CodecHelper::writeString($out, $pk->worldName);
    }
}