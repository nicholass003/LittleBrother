<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v354;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\LevelChunkPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use function chr;
use function ord;
use function substr;

class LevelChunkCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : LevelChunkPacket{
        $pk = new LevelChunkPacket();
        $pk->position = CodecHelper::readChunkPosition($in);
        $payload = CodecHelper::readString($in);
        $pk->subChunkCount = $payload === '' ? 0 : ord($payload[0]);
        $pk->payload = substr($payload, 1);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof LevelChunkPacket);
        if($pk->clientSubChunkRequestsEnabled || $pk->cacheEnabled || ($pk->usedBlobHashes ?? []) !== []){
            throw new \InvalidArgumentException("Protocols below 361 need the full chunk, without blob cache or sub chunk requests");
        }
        CodecHelper::writeChunkPosition($out, $pk->position);
        CodecHelper::writeString($out, chr($pk->subChunkCount) . $pk->payload);
    }
}