<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\ContainerOpenPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class ContainerOpenCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ContainerOpenPacket{
        $pk = new ContainerOpenPacket();
        $pk->windowId = Byte::readUnsigned($in);
        $pk->windowType = Byte::readUnsigned($in);
        $pk->slotCount = Binary::readShort($in);
        $pk->blockPosition = $codec->read(BlockPosition::class, $in);
        if($in->getUnreadLength() > 0){
            $pk->actorUniqueId = Binary::readLong($in);
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ContainerOpenPacket);
        Byte::writeUnsigned($out, $pk->windowId);
        Byte::writeUnsigned($out, $pk->windowType);
        Binary::writeShort($out, $pk->slotCount);
        $codec->write(BlockPosition::class, $out, $pk->blockPosition);
        Binary::writeLong($out, $pk->actorUniqueId);
    }
}