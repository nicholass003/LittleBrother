<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\BatchPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use function zlib_decode;
use function zlib_encode;
use const ZLIB_ENCODING_DEFLATE;

class BatchCodec implements Codec{

    private const MAX_DECOMPRESSED_SIZE = 2 * 1024 * 1024;
    private const COMPRESSION_LEVEL = 7;

    public function decode(ByteBufferReader $in, CodecType $codec) : BatchPacket{
        $pk = new BatchPacket();
        $data = @zlib_decode($in->readByteArray($in->getUnreadLength()), self::MAX_DECOMPRESSED_SIZE);
        if($data === false){
            throw new DataDecodeException("Failed to decompress batch packet");
        }
        $reader = new ByteBufferReader($data);
        while($reader->getUnreadLength() > 0){
            $pk->payloads[] = CodecHelper::readString($reader);
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof BatchPacket);
        $writer = new ByteBufferWriter();
        foreach($pk->payloads as $payload){
            CodecHelper::writeString($writer, $payload);
        }
        $out->writeByteArray((string) zlib_encode($writer->getData(), ZLIB_ENCODING_DEFLATE, self::COMPRESSION_LEVEL));
    }
}