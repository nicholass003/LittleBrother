<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\SetEntityDataPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class SetEntityDataCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : SetEntityDataPacket{
        $pk = new SetEntityDataPacket();
        $pk->actorRuntimeId = Binary::readLong($in);
        while(($entry = $codec->read(MetadataEntry::class, $in)) !== null){
            $pk->metadata[] = $entry;
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof SetEntityDataPacket);
        Binary::writeLong($out, $pk->actorRuntimeId);
        foreach($pk->metadata as $entry){
            $codec->write(MetadataEntry::class, $out, $entry);
        }
        $codec->write(MetadataEntry::class, $out, null);
    }
}