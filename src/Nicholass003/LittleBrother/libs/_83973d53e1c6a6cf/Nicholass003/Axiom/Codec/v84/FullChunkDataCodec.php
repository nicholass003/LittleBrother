<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\FullChunkDataPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class FullChunkDataCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : FullChunkDataPacket{
        $pk = new FullChunkDataPacket();
        $pk->chunkX = Binary::readInt($in);
        $pk->chunkZ = Binary::readInt($in);
        $pk->order = Byte::readUnsigned($in);
        $pk->data = Binary::readByteArray($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof FullChunkDataPacket);
        Binary::writeInt($out, $pk->chunkX);
        Binary::writeInt($out, $pk->chunkZ);
        Byte::writeUnsigned($out, $pk->order);
        Binary::writeByteArray($out, $pk->data);
    }
}