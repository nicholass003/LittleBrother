<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Chat\ChatFormatting;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Chat\SignedChat;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\ChatPacket;

class ChatCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ChatPacket{
        $pk = new ChatPacket();
        $pk->signedChat = $codec->read(SignedChat::class, $in);
        $pk->roomId = CodecHelper::readOptional($in, CodecHelper::readString(...));
        $pk->formatting = CodecHelper::readOptional($in, fn($in) => $codec->read(ChatFormatting::class, $in));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ChatPacket);
        $codec->write(SignedChat::class, $out, $pk->signedChat);
        CodecHelper::writeOptional($out, $pk->roomId, CodecHelper::writeString(...));
        CodecHelper::writeOptional($out, $pk->formatting, fn($out, $v) => $codec->write(ChatFormatting::class, $out, $v));
    }
}