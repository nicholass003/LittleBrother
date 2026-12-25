<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v91;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\FullChunkDataPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class FullChunkDataCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : FullChunkDataPacket{
        $pk = new FullChunkDataPacket();
        $pk->chunkX = VarInt::readSignedInt($in);
        $pk->chunkZ = VarInt::readSignedInt($in);
        $pk->order = Byte::readUnsigned($in);
        $pk->data = CodecHelper::readString($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof FullChunkDataPacket);
        VarInt::writeSignedInt($out, $pk->chunkX);
        VarInt::writeSignedInt($out, $pk->chunkZ);
        Byte::writeUnsigned($out, $pk->order);
        CodecHelper::writeString($out, $pk->data);
    }
}