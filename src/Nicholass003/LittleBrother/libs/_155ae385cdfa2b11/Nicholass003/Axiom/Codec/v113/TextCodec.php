<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\TextPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use pmmp\encoding\VarInt;
use function count;

class TextCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : TextPacket{
        $pk = new TextPacket();
        $pk->type = Byte::readUnsigned($in);
        switch($pk->type){
            case TextPacket::TYPE_POPUP:
            case TextPacket::TYPE_CHAT:
            case TextPacket::TYPE_WHISPER:
            case TextPacket::TYPE_ANNOUNCEMENT:
                $pk->sourceName = CodecHelper::readString($in);
            case TextPacket::TYPE_RAW:
            case TextPacket::TYPE_TIP:
            case TextPacket::TYPE_SYSTEM:
                $pk->message = CodecHelper::readString($in);
                break;
            case TextPacket::TYPE_TRANSLATION:
                $pk->message = CodecHelper::readString($in);
                for($i = 0, $count = VarInt::readUnsignedInt($in); $i < $count; ++$i){
                    $pk->parameters[] = CodecHelper::readString($in);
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
            case TextPacket::TYPE_WHISPER:
            case TextPacket::TYPE_ANNOUNCEMENT:
                CodecHelper::writeString($out, $pk->sourceName);
            case TextPacket::TYPE_RAW:
            case TextPacket::TYPE_TIP:
            case TextPacket::TYPE_SYSTEM:
                CodecHelper::writeString($out, $pk->message);
                break;
            case TextPacket::TYPE_TRANSLATION:
                CodecHelper::writeString($out, $pk->message);
                VarInt::writeUnsignedInt($out, count($pk->parameters));
                foreach($pk->parameters as $parameter){
                    CodecHelper::writeString($out, $parameter);
                }
                break;
            default:
                throw new \InvalidArgumentException("Unknown text type $pk->type");
        }
    }
}