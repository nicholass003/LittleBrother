<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\BatchPacket;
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
        $data = @zlib_decode(Binary::readByteArray($in), self::MAX_DECOMPRESSED_SIZE);
        if($data === false){
            throw new DataDecodeException("Failed to decompress batch packet");
        }
        $reader = new ByteBufferReader($data);
        while($reader->getUnreadLength() > 0){
            $pk->payloads[] = Binary::readByteArray($reader);
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof BatchPacket);
        $writer = new ByteBufferWriter();
        foreach($pk->payloads as $payload){
            Binary::writeByteArray($writer, $payload);
        }
        Binary::writeByteArray($out, (string) zlib_encode($writer->getData(), ZLIB_ENCODING_DEFLATE, self::COMPRESSION_LEVEL));
    }
}