<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\TakeItemEntityPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class TakeItemEntityCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : TakeItemEntityPacket{
        $pk = new TakeItemEntityPacket();
        $pk->itemActorRuntimeId = CodecHelper::readActorRuntimeId($in);
        $pk->takerActorRuntimeId = CodecHelper::readActorRuntimeId($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof TakeItemEntityPacket);
        CodecHelper::writeActorRuntimeId($out, $pk->itemActorRuntimeId);
        CodecHelper::writeActorRuntimeId($out, $pk->takerActorRuntimeId);
    }
}