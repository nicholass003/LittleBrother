<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v448;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\EducationSettingsPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class EducationSettingsCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : EducationSettingsPacket{
        $pk = new EducationSettingsPacket();
        $pk->codeBuilderDefaultUri = CodecHelper::readString($in);
        $pk->codeBuilderTitle = CodecHelper::readString($in);
        $pk->canResizeCodeBuilder = CodecHelper::readBool($in);
        $pk->codeBuilderOverrideUri = CodecHelper::readOptional($in, fn($i) => CodecHelper::readString($i));
        $pk->hasQuiz = CodecHelper::readBool($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof EducationSettingsPacket);
        CodecHelper::writeString($out, $pk->codeBuilderDefaultUri);
        CodecHelper::writeString($out, $pk->codeBuilderTitle);
        CodecHelper::writeBool($out, $pk->canResizeCodeBuilder);
        CodecHelper::writeOptional($out, $pk->codeBuilderOverrideUri, fn($o, $v) => CodecHelper::writeString($o, $v));
        CodecHelper::writeBool($out, $pk->hasQuiz);
    }
}