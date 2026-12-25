<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\LoginPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use pmmp\encoding\LE;
use function strlen;
use function zlib_decode;
use function zlib_encode;
use const ZLIB_ENCODING_DEFLATE;

class LoginCodec implements Codec{

    private const MAX_DECOMPRESSED_SIZE = 2 * 1024 * 1024;
    private const COMPRESSION_LEVEL = 7;

    public function decode(ByteBufferReader $in, CodecType $codec) : LoginPacket{
        $pk = new LoginPacket();
        $pk->protocol = Binary::readInt($in);
        $data = @zlib_decode(Binary::readByteArray($in), self::MAX_DECOMPRESSED_SIZE);
        if($data === false){
            throw new DataDecodeException("Failed to decompress the login body");
        }
        $reader = new ByteBufferReader($data);
        $pk->authInfoJson = $reader->readByteArray(LE::readUnsignedInt($reader));
        $pk->clientDataJwt = $reader->readByteArray(LE::readUnsignedInt($reader));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof LoginPacket);
        Binary::writeInt($out, $pk->protocol);
        $writer = new ByteBufferWriter();
        LE::writeUnsignedInt($writer, strlen($pk->authInfoJson));
        $writer->writeByteArray($pk->authInfoJson);
        LE::writeUnsignedInt($writer, strlen($pk->clientDataJwt));
        $writer->writeByteArray($pk->clientDataJwt);
        Binary::writeByteArray($out, (string) zlib_encode($writer->getData(), ZLIB_ENCODING_DEFLATE, self::COMPRESSION_LEVEL));
    }
}