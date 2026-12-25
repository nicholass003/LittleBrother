<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\TextPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use function count;

class TextCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : TextPacket{
        $pk = new TextPacket();
        $pk->type = Byte::readUnsigned($in);
        switch($pk->type){
            case TextPacket::TYPE_POPUP:
            case TextPacket::TYPE_CHAT:
                $pk->sourceName = Binary::readString($in);
            case TextPacket::TYPE_RAW:
            case TextPacket::TYPE_TIP:
            case TextPacket::TYPE_SYSTEM:
                $pk->message = Binary::readString($in);
                break;
            case TextPacket::TYPE_TRANSLATION:
                $pk->message = Binary::readString($in);
                for($i = 0, $count = Byte::readUnsigned($in); $i < $count; ++$i){
                    $pk->parameters[] = Binary::readString($in);
                }
                break;
            default:
                throw new DataDecodeException("Unknown text type $pk->type");
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof TextPacket);
        Byte::writeUnsigned($out, $pk->type);
        switch($pk->type){
            case TextPacket::TYPE_POPUP:
            case TextPacket::TYPE_CHAT:
                Binary::writeString($out, $pk->sourceName);
            case TextPacket::TYPE_RAW:
            case TextPacket::TYPE_TIP:
            case TextPacket::TYPE_SYSTEM:
                Binary::writeString($out, $pk->message);
                break;
            case TextPacket::TYPE_TRANSLATION:
                Binary::writeString($out, $pk->message);
                Byte::writeUnsigned($out, count($pk->parameters));
                foreach($pk->parameters as $parameter){
                    Binary::writeString($out, $parameter);
                }
                break;
            default:
                throw new \InvalidArgumentException("Unknown text type $pk->type");
        }
    }
}