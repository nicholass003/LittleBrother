<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Entity\UpdateAttribute;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\UpdateAttributesPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use function count;

class UpdateAttributesCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : UpdateAttributesPacket{
        $pk = new UpdateAttributesPacket();
        $pk->actorRuntimeId = Binary::readLong($in);
        for($i = 0, $count = Binary::readShort($in); $i < $count; ++$i){
            $pk->entries[] = $codec->read(UpdateAttribute::class, $in);
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof UpdateAttributesPacket);
        Binary::writeLong($out, $pk->actorRuntimeId);
        Binary::writeShort($out, count($pk->entries));
        foreach($pk->entries as $v){
            $codec->write(UpdateAttribute::class, $out, $v);
        }
    }
}