<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\MovePlayerMode;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\MovePlayerPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class MovePlayerCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : MovePlayerPacket{
        $pk = new MovePlayerPacket();
        $pk->actorRuntimeId = Binary::readLong($in);
        $pk->position = $codec->read(Vec3::class, $in);
        $pk->yaw = Binary::readFloat($in);
        $pk->headYaw = Binary::readFloat($in);
        $pk->pitch = Binary::readFloat($in);
        $pk->mode = MovePlayerMode::fromPacket(Byte::readUnsigned($in));
        $pk->onGround = CodecHelper::readBool($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof MovePlayerPacket);
        Binary::writeLong($out, $pk->actorRuntimeId);
        $codec->write(Vec3::class, $out, $pk->position);
        Binary::writeFloat($out, $pk->yaw);
        Binary::writeFloat($out, $pk->headYaw);
        Binary::writeFloat($out, $pk->pitch);
        Byte::writeUnsigned($out, $pk->mode->toPacket());
        CodecHelper::writeBool($out, $pk->onGround);
    }
}