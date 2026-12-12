<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Packet\Legacy\FullChunkDataPacket;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/FullChunkDataPacket.php
 *
 * @since v41
 */
class FullChunkDataCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : FullChunkDataPacket{
        $pk = new FullChunkDataPacket();
        $pk->chunkX = Binary::readInt($in);
        $pk->chunkZ = Binary::readInt($in);
        $pk->order = Binary::readByte($in);
        $pk->data = Binary::readByteArray($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof FullChunkDataPacket);
        Binary::writeInt($out, $pk->chunkX);
        Binary::writeInt($out, $pk->chunkZ);
        Binary::writeByte($out, $pk->order);
        Binary::writeByteArray($out, $pk->data);
    }
}