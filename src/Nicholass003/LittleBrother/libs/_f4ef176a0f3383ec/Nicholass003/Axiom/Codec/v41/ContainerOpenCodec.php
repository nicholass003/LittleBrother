<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Legacy\ContainerOpenPacket;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/ContainerOpenPacket.php
 *
 * @since v41
 */
class ContainerOpenCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ContainerOpenPacket{
        $pk = new ContainerOpenPacket();
        $pk->windowid = Binary::readByte($in);
        $pk->type = Binary::readByte($in);
        $pk->slots = Binary::readShort($in);
        $pk->x = Binary::readInt($in);
        $pk->y = Binary::readInt($in);
        $pk->z = Binary::readInt($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ContainerOpenPacket);
        Binary::writeByte($out, $pk->windowid);
        Binary::writeByte($out, $pk->type);
        Binary::writeShort($out, $pk->slots);
        Binary::writeInt($out, $pk->x);
        Binary::writeInt($out, $pk->y);
        Binary::writeInt($out, $pk->z);
    }
}