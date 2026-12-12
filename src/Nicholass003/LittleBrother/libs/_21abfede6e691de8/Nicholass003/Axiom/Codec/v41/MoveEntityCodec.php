<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Legacy\EntityMovement;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Legacy\MoveEntityPacket;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\BE;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/MoveEntityPacket.php
 * The y position of a player is at eye height.
 *
 * @since v41
 */
class MoveEntityCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : MoveEntityPacket{
        $pk = new MoveEntityPacket();
        $count = BE::readUnsignedInt($in);
        for($i = 0; $i < $count; ++$i){
            $pk->entities[] = $codec->read(EntityMovement::class, $in);
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof MoveEntityPacket);
        BE::writeUnsignedInt($out, count($pk->entities));
        foreach($pk->entities as $movement){
            $codec->write(EntityMovement::class, $out, $movement);
        }
    }
}