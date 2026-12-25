<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v844;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\GameMode;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\UpdatePlayerGameTypePacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class UpdatePlayerGameTypeCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : UpdatePlayerGameTypePacket{
        $pk = new UpdatePlayerGameTypePacket();
        $pk->gameMode = GameMode::fromPacket(VarInt::readSignedInt($in));
        $pk->playerActorUniqueId = CodecHelper::readActorUniqueId($in);
        $pk->tick = VarInt::readUnsignedLong($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof UpdatePlayerGameTypePacket);
        VarInt::writeSignedInt($out, $pk->gameMode->toPacket());
        CodecHelper::writeActorUniqueId($out, $pk->playerActorUniqueId);
        VarInt::writeUnsignedLong($out, $pk->tick);
    }
}