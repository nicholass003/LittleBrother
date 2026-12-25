<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v201;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\UpdateBlockPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class UpdateBlockCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : UpdateBlockPacket{
        $pk = new UpdateBlockPacket();
        $pk->blockPosition = CodecHelper::readBlockPosition($in);
        $pk->blockRuntimeId = 0;
        $pk->legacyBlockId = VarInt::readUnsignedInt($in);
        $data = VarInt::readUnsignedInt($in);
        $pk->legacyBlockData = $data & 0x0f;
        $pk->flags = $data >> 4;
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof UpdateBlockPacket);
        CodecHelper::writeBlockPosition($out, $pk->blockPosition);
        VarInt::writeUnsignedInt($out, $pk->legacyBlockId ?? throw new \InvalidArgumentException("Protocols below 223 have no block runtime ids"));
        VarInt::writeUnsignedInt($out, ($pk->flags << 4) | ($pk->legacyBlockData & 0x0f));
    }
}