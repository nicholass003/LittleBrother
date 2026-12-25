<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\ResourcePackDataInfoPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class ResourcePackDataInfoCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ResourcePackDataInfoPacket{
        $pk = new ResourcePackDataInfoPacket();
        $pk->packId = CodecHelper::readString($in);
        $pk->maxChunkSize = LE::readSignedInt($in);
        $pk->chunkCount = LE::readSignedInt($in);
        $pk->compressedPackSize = LE::readSignedLong($in);
        $pk->sha256 = CodecHelper::readString($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ResourcePackDataInfoPacket);
        CodecHelper::writeString($out, $pk->packId);
        LE::writeSignedInt($out, $pk->maxChunkSize);
        LE::writeSignedInt($out, $pk->chunkCount);
        LE::writeSignedLong($out, $pk->compressedPackSize);
        CodecHelper::writeString($out, $pk->sha256);
    }
}