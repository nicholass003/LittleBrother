<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v844;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\LoadingScreenType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\ServerboundLoadingScreenPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class ServerboundLoadingScreenCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ServerboundLoadingScreenPacket{
        $pk = new ServerboundLoadingScreenPacket();
        $pk->type = LoadingScreenType::fromPacket(VarInt::readSignedInt($in));
        $pk->loadingScreenId = CodecHelper::readOptional($in, LE::readUnsignedInt(...));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ServerboundLoadingScreenPacket);
        VarInt::writeSignedInt($out, $pk->type->toPacket());
        CodecHelper::writeOptional($out, $pk->loadingScreenId, LE::writeUnsignedInt(...));
    }
}