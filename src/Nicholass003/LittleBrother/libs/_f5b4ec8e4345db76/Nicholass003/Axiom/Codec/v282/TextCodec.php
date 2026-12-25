<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v282;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\TextType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\TextPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use function count;

class TextCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : TextPacket{
        $pk = new TextPacket();
        $type = Byte::readUnsigned($in);
        $pk->type = $type === 9 ? TextType::JSON : TextType::fromPacket($type);
        $pk->needsTranslation = CodecHelper::readBool($in);
        switch($pk->type){
            case TextType::CHAT:
            case TextType::WHISPER:
            case TextType::ANNOUNCEMENT:
                $pk->sourceName = CodecHelper::readString($in);
                $pk->sourceThirdPartyName = CodecHelper::readString($in);
                $pk->sourcePlatformId = VarInt::readSignedInt($in);
            case TextType::RAW:
            case TextType::TIP:
            case TextType::SYSTEM:
            case TextType::JSON:
                $pk->message = CodecHelper::readString($in);
                break;
            case TextType::TRANSLATION:
            case TextType::POPUP:
            case TextType::JUKEBOX_POPUP:
                $pk->message = CodecHelper::readString($in);
                $count = VarInt::readUnsignedInt($in);
                for($i = 0; $i < $count; $i++){
                    $pk->parameters[] = CodecHelper::readString($in);
                }
                break;
            default:
                throw new \InvalidArgumentException("Text type " . $pk->type->name . " does not exist before protocol 407");
        }
        $pk->xboxUserId = CodecHelper::readString($in);
        $pk->platformChatId = CodecHelper::readString($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof TextPacket);
        Byte::writeUnsigned($out, $pk->type === TextType::JSON ? 9 : $pk->type->toPacket());
        CodecHelper::writeBool($out, $pk->needsTranslation);
        switch($pk->type){
            case TextType::CHAT:
            case TextType::WHISPER:
            case TextType::ANNOUNCEMENT:
                CodecHelper::writeString($out, $pk->sourceName);
                CodecHelper::writeString($out, $pk->sourceThirdPartyName);
                VarInt::writeSignedInt($out, $pk->sourcePlatformId);
            case TextType::RAW:
            case TextType::TIP:
            case TextType::SYSTEM:
            case TextType::JSON:
                CodecHelper::writeString($out, $pk->message);
                break;
            case TextType::TRANSLATION:
            case TextType::POPUP:
            case TextType::JUKEBOX_POPUP:
                CodecHelper::writeString($out, $pk->message);
                VarInt::writeUnsignedInt($out, count($pk->parameters));
                foreach($pk->parameters as $p){
                    CodecHelper::writeString($out, $p);
                }
                break;
            default:
                throw new \InvalidArgumentException("Text type " . $pk->type->name . " does not exist before protocol 407");
        }
        CodecHelper::writeString($out, $pk->xboxUserId);
        CodecHelper::writeString($out, $pk->platformChatId);
    }
}