<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\StartGamePacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class StartGameCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : StartGamePacket{
        $pk = new StartGamePacket();
        $pk->seed = Binary::readInt($in);
        $pk->dimension = Byte::readUnsigned($in);
        $pk->generator = Binary::readInt($in);
        $pk->worldGamemode = Binary::readInt($in);
        $pk->playerGamemode = $pk->worldGamemode;
        $pk->actorRuntimeId = Binary::readLong($in);
        $pk->actorUniqueId = $pk->actorRuntimeId;
        $pk->spawnPosition = $codec->read(BlockPosition::class, $in);
        $pk->position = $codec->read(Vec3::class, $in);
        $pk->hasAchievementsDisabled = CodecHelper::readBool($in);
        $pk->dayCycleStopTime = Byte::readUnsigned($in);
        $pk->eduMode = CodecHelper::readBool($in);
        $pk->rainLevel = Binary::readFloat($in);
        $pk->lightningLevel = Binary::readFloat($in);
        $pk->levelId = Binary::readString($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof StartGamePacket);
        Binary::writeInt($out, $pk->seed);
        Byte::writeUnsigned($out, $pk->dimension);
        Binary::writeInt($out, $pk->generator);
        Binary::writeInt($out, $pk->worldGamemode);
        Binary::writeLong($out, $pk->actorRuntimeId);
        $codec->write(BlockPosition::class, $out, $pk->spawnPosition);
        $codec->write(Vec3::class, $out, $pk->position);
        CodecHelper::writeBool($out, $pk->hasAchievementsDisabled);
        Byte::writeUnsigned($out, $pk->dayCycleStopTime);
        CodecHelper::writeBool($out, $pk->eduMode);
        Binary::writeFloat($out, $pk->rainLevel);
        Binary::writeFloat($out, $pk->lightningLevel);
        Binary::writeString($out, $pk->levelId);
    }
}