<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\PlayerActionPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class PlayerActionCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : PlayerActionPacket{
        $pk = new PlayerActionPacket();
        $pk->actorRuntimeId = Binary::readLong($in);
        $pk->action = Binary::readInt($in);
        $pk->blockPosition = $codec->read(BlockPosition::class, $in);
        $pk->face = Binary::readInt($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PlayerActionPacket);
        Binary::writeLong($out, $pk->actorRuntimeId);
        Binary::writeInt($out, $pk->action);
        $codec->write(BlockPosition::class, $out, $pk->blockPosition);
        Binary::writeInt($out, $pk->face);
    }
}