<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\RespawnPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class RespawnCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : RespawnPacket{
        $pk = new RespawnPacket();
        $pk->position = $codec->read(Vec3::class, $in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof RespawnPacket);
        $codec->write(Vec3::class, $out, $pk->position);
    }
}