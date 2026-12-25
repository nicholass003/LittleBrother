<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\ExplodePacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use function count;

class ExplodeCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ExplodePacket{
        $pk = new ExplodePacket();
        $pk->position = $codec->read(Vec3::class, $in);
        $pk->radius = Binary::readFloat($in);
        for($i = 0, $count = Binary::readInt($in); $i < $count; ++$i){
            $pk->records[] = new BlockPosition(Byte::readSigned($in), Byte::readSigned($in), Byte::readSigned($in));
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ExplodePacket);
        $codec->write(Vec3::class, $out, $pk->position);
        Binary::writeFloat($out, $pk->radius);
        Binary::writeInt($out, count($pk->records));
        foreach($pk->records as $record){
            Byte::writeSigned($out, $record->x);
            Byte::writeSigned($out, $record->y);
            Byte::writeSigned($out, $record->z);
        }
    }
}