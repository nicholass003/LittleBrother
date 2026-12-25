<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ResourcePackChunkDataPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use function strlen;

class ResourcePackChunkDataCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ResourcePackChunkDataPacket{
        $pk = new ResourcePackChunkDataPacket();
        $pk->packId = CodecHelper::readString($in);
        $pk->chunkIndex = LE::readSignedInt($in);
        $pk->offset = LE::readSignedLong($in);
        $pk->data = $in->readByteArray(LE::readUnsignedInt($in));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ResourcePackChunkDataPacket);
        CodecHelper::writeString($out, $pk->packId);
        LE::writeSignedInt($out, $pk->chunkIndex);
        LE::writeSignedLong($out, $pk->offset);
        LE::writeUnsignedInt($out, strlen($pk->data));
        $out->writeByteArray($pk->data);
    }
}