<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v486;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\DimensionIds;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\SpawnParticleEffectPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class SpawnParticleEffectCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : SpawnParticleEffectPacket{
        $pk = new SpawnParticleEffectPacket();
        $pk->rawDimensionId = Byte::readUnsigned($in);
        $pk->dimensionId = DimensionIds::safe($pk->rawDimensionId);
        $pk->actorUniqueId = CodecHelper::readActorUniqueId($in);
        $pk->position = CodecHelper::readVec3($in);
        $pk->particleName = CodecHelper::readString($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof SpawnParticleEffectPacket);
        $dimensionId = $pk->rawDimensionId !== null && DimensionIds::safe($pk->rawDimensionId) === $pk->dimensionId ? $pk->rawDimensionId : $pk->dimensionId->value;
        Byte::writeUnsigned($out, $dimensionId);
        CodecHelper::writeActorUniqueId($out, $pk->actorUniqueId);
        CodecHelper::writeVec3($out, $pk->position);
        CodecHelper::writeString($out, $pk->particleName);
    }
}