<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Axiom;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\LegacyFraming;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Legacy\BatchPacket;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Version\ProtocolVersion;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use function chr;
use function ord;
use function substr;
use function zlib_decode;
use function zlib_encode;
use const ZLIB_ENCODING_DEFLATE;

/**
 * Body: [int32 BE length][zlib data]. The decompressed data is a sequence of
 * [int32 BE length][entry], where an entry is [0x8e][ID][body] when serverbound and
 * [ID][body] when clientbound.
 *
 * Reference: PocketMine-MP bc3dca473, protocol/BatchPacket.php, Server::batchPackets()
 * and Network::processBatch()
 *
 * @since v41
 */
class BatchCodec implements Codec{

    private const MAX_DECOMPRESSED_SIZE = 64 * 1024 * 1024;
    private const COMPRESSION_LEVEL = 7;

    /** @param ProtocolVersion $protocol whose codecs handle the packets inside the batch */
    public function __construct(private ProtocolVersion $protocol = ProtocolVersion::v41){}

    public function decode(ByteBufferReader $in, CodecType $codec) : BatchPacket{
        $compressed = Binary::readByteArray($in);
        //zlib_decode() raises a warning on top of returning false, the exception below replaces it
        $decompressed = @zlib_decode($compressed, self::MAX_DECOMPRESSED_SIZE);
        if($decompressed === false){
            throw new DataDecodeException("Failed to decompress batch packet");
        }

        $builder = Axiom::for($this->protocol->value);
        $reader = new ByteBufferReader($decompressed);
        $pk = new BatchPacket();
        $prefixed = null;
        while($reader->getUnreadLength() > 0){
            $entry = Binary::readByteArray($reader);

            //packet IDs start at 0x8f, so a leading 0x8e is always the prefix
            $hasPrefix = $entry !== "" && ord($entry[0]) === LegacyFraming::PREFIX;
            if($prefixed !== null && $prefixed !== $hasPrefix){
                throw new DataDecodeException("Batch mixes entries with and without the 0x8e prefix");
            }
            $prefixed = $hasPrefix;
            if($hasPrefix){
                $entry = substr($entry, 1);
            }

            if($entry !== "" && ord($entry[0]) === BatchPacket::ID){
                throw new DataDecodeException("Batch packet inside batch packet");
            }
            $pk->packets[] = LegacyFraming::decodeBuffer($entry, $builder, $codec);
        }
        if($prefixed === true){
            $pk->recipient = PacketRecipient::SERVER;
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof BatchPacket);
        $prefix = match($pk->recipient){
            PacketRecipient::SERVER => chr(LegacyFraming::PREFIX),
            PacketRecipient::CLIENT => "",
            PacketRecipient::BOTH => throw new \InvalidArgumentException("Batch recipient must be CLIENT or SERVER"),
        };

        $builder = Axiom::for($this->protocol->value);
        $writer = new ByteBufferWriter();
        foreach($pk->packets as $packet){
            if($packet instanceof BatchPacket){
                throw new \InvalidArgumentException("Batch packet inside batch packet");
            }
            Binary::writeByteArray($writer, $prefix . LegacyFraming::encodeBuffer($packet, $builder, $codec));
        }
        $compressed = zlib_encode($writer->getData(), ZLIB_ENCODING_DEFLATE, self::COMPRESSION_LEVEL);
        if($compressed === false){
            throw new \RuntimeException("Failed to compress batch packet");
        }
        Binary::writeByteArray($out, $compressed);
    }
}