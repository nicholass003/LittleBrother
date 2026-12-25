<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\SpawnExperienceOrbPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use function floor;

class SpawnExperienceOrbCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : SpawnExperienceOrbPacket{
        $pk = new SpawnExperienceOrbPacket();
        $pk->actorUniqueId = Binary::readLong($in);
        $pk->position = new Vec3(Binary::readInt($in), Binary::readInt($in), Binary::readInt($in));
        $pk->amount = Binary::readInt($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof SpawnExperienceOrbPacket);
        Binary::writeLong($out, $pk->actorUniqueId);
        Binary::writeInt($out, (int) floor($pk->position->x));
        Binary::writeInt($out, (int) floor($pk->position->y));
        Binary::writeInt($out, (int) floor($pk->position->z));
        Binary::writeInt($out, $pk->amount);
    }
}