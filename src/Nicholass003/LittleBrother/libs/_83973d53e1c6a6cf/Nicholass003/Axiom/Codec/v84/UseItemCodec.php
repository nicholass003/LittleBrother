<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\UseItemPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class UseItemCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : UseItemPacket{
        $pk = new UseItemPacket();
        $pk->blockPosition = $codec->read(BlockPosition::class, $in);
        $pk->face = Byte::readUnsigned($in);
        $pk->clickPosition = $codec->read(Vec3::class, $in);
        $pk->playerPosition = $codec->read(Vec3::class, $in);
        $pk->hotbarSlot = Binary::readInt($in);
        $pk->item = $codec->read(ItemStack::class, $in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof UseItemPacket);
        $codec->write(BlockPosition::class, $out, $pk->blockPosition);
        Byte::writeUnsigned($out, $pk->face);
        $codec->write(Vec3::class, $out, $pk->clickPosition);
        $codec->write(Vec3::class, $out, $pk->playerPosition);
        Binary::writeInt($out, $pk->hotbarSlot);
        $codec->write(ItemStack::class, $out, $pk->item);
    }
}