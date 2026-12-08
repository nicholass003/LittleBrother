<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Legacy\MovePlayerPacket;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/MovePlayerPacket.php
 * The y position is at eye height, 1.62 above the feet.
 *
 * @since v41
 */
class MovePlayerCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : MovePlayerPacket{
        $pk = new MovePlayerPacket();
        $pk->eid = Binary::readLong($in);
        $pk->x = Binary::readFloat($in);
        $pk->y = Binary::readFloat($in);
        $pk->z = Binary::readFloat($in);
        $pk->yaw = Binary::readFloat($in);
        $pk->bodyYaw = Binary::readFloat($in);
        $pk->pitch = Binary::readFloat($in);
        $pk->mode = Binary::readByte($in);
        $pk->onGround = Binary::readByte($in) !== 0;
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof MovePlayerPacket);
        Binary::writeLong($out, $pk->eid);
        Binary::writeFloat($out, $pk->x);
        Binary::writeFloat($out, $pk->y);
        Binary::writeFloat($out, $pk->z);
        Binary::writeFloat($out, $pk->yaw);
        Binary::writeFloat($out, $pk->bodyYaw);
        Binary::writeFloat($out, $pk->pitch);
        Binary::writeByte($out, $pk->mode);
        Binary::writeByte($out, $pk->onGround ? 1 : 0);
    }
}