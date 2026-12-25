<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v582;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\UnlockedRecipesType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\UnlockedRecipesPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class UnlockedRecipesCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : UnlockedRecipesPacket{
        $pk = new UnlockedRecipesPacket();
        $pk->type = CodecHelper::readBool($in) ? UnlockedRecipesType::NEWLY_UNLOCKED : UnlockedRecipesType::INITIALLY_UNLOCKED;
        $pk->recipes = CodecHelper::readList($in, fn($in) => CodecHelper::readString($in));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof UnlockedRecipesPacket);
        CodecHelper::writeBool($out, $pk->type === UnlockedRecipesType::NEWLY_UNLOCKED);
        CodecHelper::writeList($out, $pk->recipes, fn($out, $s) => CodecHelper::writeString($out, $s));
    }
}