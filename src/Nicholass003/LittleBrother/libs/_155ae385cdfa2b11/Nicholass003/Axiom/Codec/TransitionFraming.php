<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\BatchPacket;
use pmmp\encoding\DataDecodeException;
use function chr;
use function ord;
use function substr;

/** @since v81 */
final class TransitionFraming{

    public const PREFIX = 0xfe;

    private function __construct(){}

    public static function decode(string $payload, CodecBuilder $builder) : Packet{
        if($payload === "" || ord($payload[0]) !== self::PREFIX){
            throw new DataDecodeException("Payload does not start with the 0xfe prefix");
        }
        //since v113 the prefix is the batch itself
        $buffer = $builder->toWireId(BatchPacket::ID) === self::PREFIX ? $payload : substr($payload, 1);
        return self::decodeBuffer($buffer, $builder);
    }

    public static function encode(Packet $packet, CodecBuilder $builder) : string{
        $buffer = self::encodeBuffer($packet, $builder);
        if($builder->toWireId(BatchPacket::ID) !== self::PREFIX){
            return chr(self::PREFIX) . $buffer;
        }
        if(!$packet instanceof BatchPacket){
            throw new \InvalidArgumentException("Since protocol 113 every packet has to be inside a batch");
        }
        return $buffer;
    }

    public static function decodeBuffer(string $buffer, CodecBuilder $builder) : Packet{
        return LegacyFraming::decodeBuffer($buffer, $builder, $builder->getCodecType());
    }

    public static function encodeBuffer(Packet $packet, CodecBuilder $builder) : string{
        return LegacyFraming::encodeBuffer($packet, $builder, $builder->getCodecType());
    }
}