<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v137;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\LevelSoundType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\LevelSoundEventV1Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use function array_filter;
use function count;
use function in_array;

class LevelSoundEventV1Codec implements Codec{

    //ids of LevelSoundType that were inserted later
    private const LATER_SOUNDS = [38, 43, 71, 72, 94, 95, 96, 97, 98, 99, 100, 128, 173, 174, 175, 176];

    public function decode(ByteBufferReader $in, CodecType $codec) : LevelSoundEventV1Packet{
        $pk = new LevelSoundEventV1Packet();
        $sound = Byte::readUnsigned($in);
        $ordinal = $sound;
        foreach(self::LATER_SOUNDS as $later){
            if($ordinal >= $later){
                ++$ordinal;
            }
        }
        $pk->sound = match($sound){
            161 => LevelSoundType::DEFAULT,
            162 => LevelSoundType::UNKNOWN,
            default => LevelSoundType::fromOrdinal($ordinal)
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
        $ordinal = $pk->sound->toOrdinal();
        Byte::writeUnsigned($out, match(true){
            $pk->sound === LevelSoundType::DEFAULT => 161,
            $pk->sound === LevelSoundType::UNKNOWN => 162,
            $ordinal >= 0 && $ordinal < 177 && !in_array($ordinal, self::LATER_SOUNDS, true) => $ordinal - count(array_filter(self::LATER_SOUNDS, fn(int $later) => $later < $ordinal)),
            default => throw new \InvalidArgumentException("Sound {$pk->sound->value} does not exist before protocol 141")
        });
        CodecHelper::writeVec3($out, $pk->position);
        VarInt::writeSignedInt($out, $pk->extraData);
        VarInt::writeSignedInt($out, $pk->entityType);
        CodecHelper::writeBool($out, $pk->isBabyMob);
        CodecHelper::writeBool($out, $pk->disableRelativeVolume);
    }
}