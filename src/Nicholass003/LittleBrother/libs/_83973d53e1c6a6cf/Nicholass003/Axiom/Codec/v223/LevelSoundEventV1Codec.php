<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v223;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\LevelSoundType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\LevelSoundEventV1Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class LevelSoundEventV1Codec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : LevelSoundEventV1Packet{
        $pk = new LevelSoundEventV1Packet();
        $sound = Byte::readUnsigned($in);
        $pk->sound = match($sound){
            178 => LevelSoundType::DEFAULT,
            179 => LevelSoundType::UNKNOWN,
            default => LevelSoundType::fromOrdinal($sound)
        };
        $pk->position = CodecHelper::readVec3($in);
        $pk->extraData = VarInt::readSignedInt($in);
        $pk->entityType = VarInt::readSignedInt($in);
        $pk->isBabyMob = CodecHelper::readBool($in);
        $pk->disableRelativeVolume = CodecHelper::readBool($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof LevelSoundEventV1Packet);
        $sound = $pk->sound->toOrdinal();
        Byte::writeUnsigned($out, match(true){
            $pk->sound === LevelSoundType::DEFAULT => 178,
            $pk->sound === LevelSoundType::UNKNOWN => 179,
            $sound >= 0 && $sound < 178 => $sound,
            default => throw new \InvalidArgumentException("Sound {$pk->sound->value} does not exist before protocol 261")
        });
        CodecHelper::writeVec3($out, $pk->position);
        VarInt::writeSignedInt($out, $pk->extraData);
        VarInt::writeSignedInt($out, $pk->entityType);
        CodecHelper::writeBool($out, $pk->isBabyMob);
        CodecHelper::writeBool($out, $pk->disableRelativeVolume);
    }
}