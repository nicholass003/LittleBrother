<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v390;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\VideoStreamConnectPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class VideoStreamConnectCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : VideoStreamConnectPacket{
        $pk = new VideoStreamConnectPacket();
        $pk->serverUri = CodecHelper::readString($in);
        $pk->frameSendFrequency = LE::readFloat($in);
        $pk->action = Byte::readUnsigned($in);
        $pk->resolutionX = LE::readSignedInt($in);
        $pk->resolutionY = LE::readSignedInt($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof VideoStreamConnectPacket);
        CodecHelper::writeString($out, $pk->serverUri);
        LE::writeFloat($out, $pk->frameSendFrequency);
        Byte::writeUnsigned($out, $pk->action);
        LE::writeSignedInt($out, $pk->resolutionX);
        LE::writeSignedInt($out, $pk->resolutionY);
    }
}