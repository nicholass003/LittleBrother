<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v898;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\PlayerVideoCapturePacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class PlayerVideoCaptureCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : PlayerVideoCapturePacket{
        $pk = new PlayerVideoCapturePacket();
        // BDS binds the same start/stop union to two fields, so it is on the wire twice and the last one wins
        for($i = 0; $i < 2; ++$i){
            $action = VarInt::readUnsignedInt($in);
            $pk->recording = match($action){
                0 => true,
                1 => false,
                default => throw new \RuntimeException("Unknown video capture action: $action"),
            };
            $pk->frameRate = $pk->recording ? LE::readUnsignedInt($in) : null;
            $pk->filePrefix = $pk->recording ? CodecHelper::readString($in) : null;
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PlayerVideoCapturePacket);
        if($pk->recording && ($pk->frameRate === null || $pk->filePrefix === null)){
            throw new \LogicException("Recording requires frameRate and filePrefix");
        }
        for($i = 0; $i < 2; ++$i){
            VarInt::writeUnsignedInt($out, $pk->recording ? 0 : 1);
            if($pk->recording){
                LE::writeUnsignedInt($out, $pk->frameRate);
                CodecHelper::writeString($out, $pk->filePrefix);
            }
        }
    }
}