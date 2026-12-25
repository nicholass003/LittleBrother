<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Attribute;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\EntityLink;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\AddEntityPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use function count;

class AddEntityCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : AddEntityPacket{
        $pk = new AddEntityPacket();
        $pk->actorRuntimeId = Binary::readLong($in);
        $pk->actorUniqueId = $pk->actorRuntimeId;
        $pk->type = Binary::readInt($in);
        $pk->position = $codec->read(Vec3::class, $in);
        $pk->motion = $codec->read(Vec3::class, $in);
        $pk->yaw = Binary::readFloat($in);
        $pk->pitch = Binary::readFloat($in);
        for($i = 0, $count = Binary::readInt($in); $i < $count; ++$i){
            $pk->attributes[] = $codec->read(Attribute::class, $in);
        }
        while(($entry = $codec->read(MetadataEntry::class, $in)) !== null){
            $pk->metadata[] = $entry;
        }
        for($i = 0, $count = Binary::readShort($in); $i < $count; ++$i){
            $pk->links[] = $codec->read(EntityLink::class, $in);
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof AddEntityPacket);
        Binary::writeLong($out, $pk->actorRuntimeId);
        Binary::writeInt($out, $pk->type);
        $codec->write(Vec3::class, $out, $pk->position);
        $codec->write(Vec3::class, $out, $pk->motion);
        Binary::writeFloat($out, $pk->yaw);
        Binary::writeFloat($out, $pk->pitch);
        Binary::writeInt($out, count($pk->attributes));
        foreach($pk->attributes as $v){
            $codec->write(Attribute::class, $out, $v);
        }
        foreach($pk->metadata as $entry){
            $codec->write(MetadataEntry::class, $out, $entry);
        }
        $codec->write(MetadataEntry::class, $out, null);
        Binary::writeShort($out, count($pk->links));
        foreach($pk->links as $v){
            $codec->write(EntityLink::class, $out, $v);
        }
    }
}