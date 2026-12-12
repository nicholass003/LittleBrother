<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v1001;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Enum\EntityIds;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\LevelSoundEventPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Registry\LevelSoundTypeRegistry;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class LevelSoundEventCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : LevelSoundEventPacket{
        $pk = new LevelSoundEventPacket();
        $pk->rawSound = CodecHelper::readString($in);
        $pk->sound = LevelSoundTypeRegistry::fromString($pk->rawSound);
        $pk->position = CodecHelper::readVec3($in);
        $pk->extraData = VarInt::readSignedInt($in);
        $pk->rawEntityType = CodecHelper::readString($in);
        $pk->entityType = EntityIds::safe($pk->rawEntityType);
        $pk->isBabyMob = CodecHelper::readBool($in);
        $pk->disableRelativeVolume = CodecHelper::readBool($in);
        $pk->actorUniqueId = LE::readSignedLong($in);
        $pk->firePosition = CodecHelper::readOptional($in, CodecHelper::readVec3(...));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof LevelSoundEventPacket);
        $sound = $pk->rawSound !== null && LevelSoundTypeRegistry::fromString($pk->rawSound) === $pk->sound ? $pk->rawSound : LevelSoundTypeRegistry::toString($pk->sound);
        CodecHelper::writeString($out, $sound);
        CodecHelper::writeVec3($out, $pk->position);
        VarInt::writeSignedInt($out, $pk->extraData);
        $entityType = $pk->rawEntityType !== null && EntityIds::safe($pk->rawEntityType) === $pk->entityType ? $pk->rawEntityType : $pk->entityType->value;
        CodecHelper::writeString($out, $entityType);
        CodecHelper::writeBool($out, $pk->isBabyMob);
        CodecHelper::writeBool($out, $pk->disableRelativeVolume);
        LE::writeSignedLong($out, $pk->actorUniqueId);
        CodecHelper::writeOptional($out, $pk->firePosition, CodecHelper::writeVec3(...));
    }
}