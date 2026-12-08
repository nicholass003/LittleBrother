<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\StartGamePacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/StartGamePacket.php
 *
 * @since v41
 */
class StartGameCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : StartGamePacket{
        $pk = new StartGamePacket();
        $pk->seed = Binary::readInt($in);
        $pk->dimension = Binary::readByte($in);
        $pk->generator = Binary::readInt($in);
        $pk->gamemode = Binary::readInt($in);
        $pk->eid = Binary::readLong($in);
        $pk->spawnX = Binary::readInt($in);
        $pk->spawnY = Binary::readInt($in);
        $pk->spawnZ = Binary::readInt($in);
        $pk->x = Binary::readFloat($in);
        $pk->y = Binary::readFloat($in);
        $pk->z = Binary::readFloat($in);
        $pk->unknown = Binary::readByte($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof StartGamePacket);
        Binary::writeInt($out, $pk->seed);
        Binary::writeByte($out, $pk->dimension);
        Binary::writeInt($out, $pk->generator);
        Binary::writeInt($out, $pk->gamemode);
        Binary::writeLong($out, $pk->eid);
        Binary::writeInt($out, $pk->spawnX);
        Binary::writeInt($out, $pk->spawnY);
        Binary::writeInt($out, $pk->spawnZ);
        Binary::writeFloat($out, $pk->x);
        Binary::writeFloat($out, $pk->y);
        Binary::writeFloat($out, $pk->z);
        Binary::writeByte($out, $pk->unknown);
    }
}