<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v2259;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\ServerboundRequestOnlineMusicPlaybackPacket;
use pmmp\encoding\LE;

class ServerboundRequestOnlineMusicPlaybackCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ServerboundRequestOnlineMusicPlaybackPacket{
        $pk = new ServerboundRequestOnlineMusicPlaybackPacket();
        $pk->requestId = LE::readUnsignedInt($in);
        $pk->soundEventName = CodecHelper::readString($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ServerboundRequestOnlineMusicPlaybackPacket);
        LE::writeUnsignedInt($out, $pk->requestId);
        CodecHelper::writeString($out, $pk->soundEventName);
    }
}