<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ResourcePack\BehaviorPackInfoEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackInfoEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\ResourcePacksInfoPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use function count;

class ResourcePacksInfoCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ResourcePacksInfoPacket{
        $pk = new ResourcePacksInfoPacket();
        $pk->mustAccept = CodecHelper::readBool($in);
        for($i = 0, $count = LE::readUnsignedShort($in); $i < $count; ++$i){
            $pk->behaviorPackEntries[] = $codec->read(BehaviorPackInfoEntry::class, $in);
        }
        for($i = 0, $count = LE::readUnsignedShort($in); $i < $count; ++$i){
            $pk->resourcePackEntries[] = $codec->read(ResourcePackInfoEntry::class, $in);
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ResourcePacksInfoPacket);
        CodecHelper::writeBool($out, $pk->mustAccept);
        LE::writeUnsignedShort($out, count($pk->behaviorPackEntries));
        foreach($pk->behaviorPackEntries as $v){
            $codec->write(BehaviorPackInfoEntry::class, $out, $v);
        }
        LE::writeUnsignedShort($out, count($pk->resourcePackEntries));
        foreach($pk->resourcePackEntries as $v){
            $codec->write(ResourcePackInfoEntry::class, $out, $v);
        }
    }
}