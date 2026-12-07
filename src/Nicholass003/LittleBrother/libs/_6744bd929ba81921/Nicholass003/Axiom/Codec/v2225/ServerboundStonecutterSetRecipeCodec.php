<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\v2225;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\ServerboundStonecutterSetRecipePacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class ServerboundStonecutterSetRecipeCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ServerboundStonecutterSetRecipePacket{
        $pk = new ServerboundStonecutterSetRecipePacket();
        $pk->containerId = Byte::readUnsigned($in);
        $pk->recipeIndex = VarInt::readSignedInt($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ServerboundStonecutterSetRecipePacket);
        Byte::writeUnsigned($out, $pk->containerId);
        VarInt::writeSignedInt($out, $pk->recipeIndex);
    }
}