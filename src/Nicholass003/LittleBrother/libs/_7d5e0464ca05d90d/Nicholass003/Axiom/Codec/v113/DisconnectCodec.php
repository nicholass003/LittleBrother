<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\DisconnectPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class DisconnectCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : DisconnectPacket{
        $pk = new DisconnectPacket();
        $pk->hideDisconnectionScreen = CodecHelper::readBool($in);
        if(!$pk->hideDisconnectionScreen){
            $pk->message = CodecHelper::readString($in);
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof DisconnectPacket);
        CodecHelper::writeBool($out, $pk->hideDisconnectionScreen);
        if(!$pk->hideDisconnectionScreen){
            CodecHelper::writeString($out, $pk->message);
        }
    }
}