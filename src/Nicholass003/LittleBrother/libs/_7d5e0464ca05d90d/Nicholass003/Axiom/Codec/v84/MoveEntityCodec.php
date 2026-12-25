<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\MoveEntityPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class MoveEntityCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : MoveEntityPacket{
        $pk = new MoveEntityPacket();
        $pk->actorRuntimeId = Binary::readLong($in);
        $pk->position = $codec->read(Vec3::class, $in);
        $pk->pitch = CodecHelper::readRotationByte($in);
        $pk->headYaw = CodecHelper::readRotationByte($in);
        $pk->yaw = CodecHelper::readRotationByte($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof MoveEntityPacket);
        Binary::writeLong($out, $pk->actorRuntimeId);
        $codec->write(Vec3::class, $out, $pk->position);
        CodecHelper::writeRotationByte($out, $pk->pitch);
        CodecHelper::writeRotationByte($out, $pk->headYaw);
        CodecHelper::writeRotationByte($out, $pk->yaw);
    }
}