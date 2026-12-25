<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v671;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\TickSyncPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class TickSyncCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : TickSyncPacket{
        $pk = new TickSyncPacket();
        $pk->clientSendTime = LE::readSignedLong($in);
        $pk->serverReceiveTime = LE::readSignedLong($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof TickSyncPacket);
        LE::writeSignedLong($out, $pk->clientSendTime);
        LE::writeSignedLong($out, $pk->serverReceiveTime);
    }
}