<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v618;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\DisconnectPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class DisconnectCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : DisconnectPacket{
        $pk = new DisconnectPacket();
        $skipMessage = CodecHelper::readBool($in);
        $pk->message = $skipMessage ? null : CodecHelper::readString($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof DisconnectPacket);
        $skipMessage = $pk->message === null;
        CodecHelper::writeBool($out, $skipMessage);
        if(!$skipMessage){
            CodecHelper::writeString($out, $pk->message ?? '');
        }
    }
}