<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v944;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\EditorNetworkPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class EditorNetworkCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : EditorNetworkPacket{
        $pk = new EditorNetworkPacket();
        $pk->isRouteToManager = CodecHelper::readBool($in);
        $pk->rawVariantName = CodecHelper::readString($in);
        $pk->rawVariantData = CodecHelper::readString($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof EditorNetworkPacket);
        CodecHelper::writeBool($out, $pk->isRouteToManager);
        CodecHelper::writeString($out, $pk->rawVariantName);
        CodecHelper::writeString($out, $pk->rawVariantData);
    }
}