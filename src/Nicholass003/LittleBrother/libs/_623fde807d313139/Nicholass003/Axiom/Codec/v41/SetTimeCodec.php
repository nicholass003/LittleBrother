<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Legacy\SetTimePacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/SetTimePacket.php
 * The time is the wire value, where one day is 19200.
 *
 * @since v41
 */
class SetTimeCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : SetTimePacket{
        $pk = new SetTimePacket();
        $pk->time = Binary::readInt($in);
        $pk->started = Binary::readByte($in) !== 0;
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof SetTimePacket);
        Binary::writeInt($out, $pk->time);
        Binary::writeByte($out, $pk->started ? 1 : 0);
    }
}