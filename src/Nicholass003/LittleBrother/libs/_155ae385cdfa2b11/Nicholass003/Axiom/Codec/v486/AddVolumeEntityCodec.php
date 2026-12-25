<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v486;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\AddVolumeEntityPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class AddVolumeEntityCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : AddVolumeEntityPacket{
        $pk = new AddVolumeEntityPacket();
        $pk->entityNetId = VarInt::readUnsignedInt($in);
        $pk->nbtData = CodecHelper::readNbt($in);
        $pk->jsonIdentifier = CodecHelper::readString($in);
        $pk->instanceName = CodecHelper::readString($in);
        $pk->minBound = new BlockPosition(0, 0, 0);
        $pk->maxBound = new BlockPosition(0, 0, 0);
        $pk->engineVersion = CodecHelper::readString($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof AddVolumeEntityPacket);
        VarInt::writeUnsignedInt($out, $pk->entityNetId);
        CodecHelper::writeNbt($out, $pk->nbtData);
        CodecHelper::writeString($out, $pk->jsonIdentifier);
        CodecHelper::writeString($out, $pk->instanceName);
        CodecHelper::writeString($out, $pk->engineVersion);
    }
}