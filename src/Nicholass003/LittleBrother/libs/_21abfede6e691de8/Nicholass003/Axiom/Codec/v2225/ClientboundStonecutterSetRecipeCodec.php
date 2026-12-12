<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\v2225;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\ClientboundStonecutterSetRecipePacket;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class ClientboundStonecutterSetRecipeCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ClientboundStonecutterSetRecipePacket{
        $pk = new ClientboundStonecutterSetRecipePacket();
        $pk->playerActorUniqueId = CodecHelper::readActorUniqueId($in);
        $pk->containerId = Byte::readUnsigned($in);
        $pk->recipeIndex = VarInt::readSignedInt($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ClientboundStonecutterSetRecipePacket);
        CodecHelper::writeActorUniqueId($out, $pk->playerActorUniqueId);
        Byte::writeUnsigned($out, $pk->containerId);
        VarInt::writeSignedInt($out, $pk->recipeIndex);
    }
}