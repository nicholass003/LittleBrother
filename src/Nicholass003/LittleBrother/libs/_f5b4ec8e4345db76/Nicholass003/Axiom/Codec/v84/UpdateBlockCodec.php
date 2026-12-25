<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\UpdateBlockPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class UpdateBlockCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : UpdateBlockPacket{
        $pk = new UpdateBlockPacket();
        $x = Binary::readInt($in);
        $z = Binary::readInt($in);
        $pk->blockPosition = new BlockPosition($x, Binary::readByte($in), $z);
        $pk->blockId = Binary::readByte($in);
        $aux = Binary::readByte($in);
        $pk->blockData = $aux & 0x0f;
        $pk->flags = $aux >> 4;
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof UpdateBlockPacket);
        Binary::writeInt($out, $pk->blockPosition->x);
        Binary::writeInt($out, $pk->blockPosition->z);
        Binary::writeByte($out, $pk->blockPosition->y);
        Binary::writeByte($out, $pk->blockId);
        Binary::writeByte($out, ($pk->flags << 4) | $pk->blockData);
    }
}