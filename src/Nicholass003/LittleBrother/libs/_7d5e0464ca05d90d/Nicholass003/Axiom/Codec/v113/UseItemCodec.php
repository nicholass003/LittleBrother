<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\UseItemPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class UseItemCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : UseItemPacket{
        $pk = new UseItemPacket();
        $pk->blockPosition = CodecHelper::readBlockPosition($in);
        $pk->blockId = VarInt::readUnsignedInt($in);
        $pk->face = VarInt::readSignedInt($in);
        $pk->clickPosition = CodecHelper::readVec3($in);
        $pk->playerPosition = CodecHelper::readVec3($in);
        $pk->hotbarSlot = VarInt::readSignedInt($in);
        $pk->item = $codec->read(ItemStack::class, $in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof UseItemPacket);
        CodecHelper::writeBlockPosition($out, $pk->blockPosition);
        VarInt::writeUnsignedInt($out, $pk->blockId);
        VarInt::writeSignedInt($out, $pk->face);
        CodecHelper::writeVec3($out, $pk->clickPosition);
        CodecHelper::writeVec3($out, $pk->playerPosition);
        VarInt::writeSignedInt($out, $pk->hotbarSlot);
        $codec->write(ItemStack::class, $out, $pk->item);
    }
}