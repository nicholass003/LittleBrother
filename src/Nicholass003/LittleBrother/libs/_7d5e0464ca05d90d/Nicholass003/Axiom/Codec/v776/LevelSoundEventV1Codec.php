<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v776;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\LevelSoundType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\LevelSoundEventV1Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class LevelSoundEventV1Codec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : LevelSoundEventV1Packet{
        $pk = new LevelSoundEventV1Packet();
        $pk->sound = LevelSoundType::fromOrdinal(Byte::readUnsigned($in));
        $pk->position = CodecHelper::readVec3($in);
        $pk->extraData = VarInt::readSignedInt($in);
        $pk->entityType = VarInt::readSignedInt($in);
        $pk->isBabyMob = CodecHelper::readBool($in);
        $pk->disableRelativeVolume = CodecHelper::readBool($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof LevelSoundEventV1Packet);
        Byte::writeUnsigned($out, $pk->sound->toOrdinal());
        CodecHelper::writeVec3($out, $pk->position);
        VarInt::writeSignedInt($out, $pk->extraData);
        VarInt::writeSignedInt($out, $pk->entityType);
        CodecHelper::writeBool($out, $pk->isBabyMob);
        CodecHelper::writeBool($out, $pk->disableRelativeVolume);
    }
}