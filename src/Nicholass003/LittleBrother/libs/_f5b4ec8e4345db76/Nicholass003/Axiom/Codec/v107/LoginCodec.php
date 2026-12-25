<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v107;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\LoginPacket;
use pmmp\encoding\BE;
use pmmp\encoding\Byte;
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
        $pk->protocol = BE::readSignedInt($in);
        $pk->gameEdition = Byte::readUnsigned($in);
        $data = @zlib_decode(CodecHelper::readString($in), self::MAX_DECOMPRESSED_SIZE);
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
        BE::writeSignedInt($out, $pk->protocol);
        Byte::writeUnsigned($out, $pk->gameEdition);
        $writer = new ByteBufferWriter();
        LE::writeUnsignedInt($writer, strlen($pk->authInfoJson));
        $writer->writeByteArray($pk->authInfoJson);
        LE::writeUnsignedInt($writer, strlen($pk->clientDataJwt));
        $writer->writeByteArray($pk->clientDataJwt);
        CodecHelper::writeString($out, (string) zlib_encode($writer->getData(), ZLIB_ENCODING_DEFLATE, self::COMPRESSION_LEVEL));
    }
}