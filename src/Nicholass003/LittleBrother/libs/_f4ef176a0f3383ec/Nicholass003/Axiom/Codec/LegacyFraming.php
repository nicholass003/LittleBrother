<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use function chr;
use function ord;
use function sprintf;
use function substr;

/**
 * Packet framing of 0.14: a RakNet payload is [0x8e][packet ID][body].
 *
 * Reference: PocketMine-MP bc3dca473, network/RakLibInterface.php
 *
 * @since v41
 */
final class LegacyFraming{

    public const PREFIX = 0x8e;

    private function __construct(){}

    /** Decodes a whole RakNet payload. */
    public static function decode(string $payload, CodecBuilder $builder) : Packet{
        if($payload === "" || ord($payload[0]) !== self::PREFIX){
            throw new DataDecodeException("Payload does not start with the 0x8e prefix");
        }
        return self::decodeBuffer(substr($payload, 1), $builder, $builder->getCodecType());
    }

    /** Encodes a packet into a whole RakNet payload. */
    public static function encode(Packet $packet, CodecBuilder $builder) : string{
        return chr(self::PREFIX) . self::encodeBuffer($packet, $builder, $builder->getCodecType());
    }

    /** Decodes [packet ID][body] and requires the body to be fully consumed. */
    public static function decodeBuffer(string $buffer, CodecBuilder $builder, CodecType $codecType) : Packet{
        if($buffer === ""){
            throw new DataDecodeException("Missing packet ID");
        }
        $packetId = ord($buffer[0]);
        $codec = $builder->get($packetId) ?? throw new DataDecodeException(sprintf("No codec for packet 0x%02x", $packetId));

        $in = new ByteBufferReader(substr($buffer, 1));
        $packet = $codec->decode($in, $codecType);
        if($in->getUnreadLength() > 0){
            throw new DataDecodeException(sprintf("Packet 0x%02x has %d unread bytes", $packetId, $in->getUnreadLength()));
        }
        return $packet;
    }

    /** Encodes a packet into [packet ID][body]. */
    public static function encodeBuffer(Packet $packet, CodecBuilder $builder, CodecType $codecType) : string{
        $codec = $builder->get($packet::ID) ?? throw new \InvalidArgumentException(sprintf("No codec for packet 0x%02x", $packet::ID));

        $out = new ByteBufferWriter();
        $codec->encode($out, $packet, $codecType);
        return chr($packet::ID) . $out->getData();
    }
}