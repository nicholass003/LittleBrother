<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v448;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\PhotoTransferPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class PhotoTransferCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : PhotoTransferPacket{
        $pk = new PhotoTransferPacket();
        $pk->photoName = CodecHelper::readString($in);
        $pk->photoData = CodecHelper::readString($in);
        $pk->bookId = CodecHelper::readString($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PhotoTransferPacket);
        CodecHelper::writeString($out, $pk->photoName);
        CodecHelper::writeString($out, $pk->photoData);
        CodecHelper::writeString($out, $pk->bookId);
    }
}