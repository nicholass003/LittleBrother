<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackStackEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\ResourcePackStackPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use function count;

class ResourcePackStackCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ResourcePackStackPacket{
        $pk = new ResourcePackStackPacket();
        $pk->mustAccept = CodecHelper::readBool($in);
        for($i = 0, $count = LE::readUnsignedShort($in); $i < $count; ++$i){
            $pk->behaviorPackStack[] = $codec->read(ResourcePackStackEntry::class, $in);
        }
        for($i = 0, $count = LE::readUnsignedShort($in); $i < $count; ++$i){
            $pk->resourcePackStack[] = $codec->read(ResourcePackStackEntry::class, $in);
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ResourcePackStackPacket);
        CodecHelper::writeBool($out, $pk->mustAccept);
        LE::writeUnsignedShort($out, count($pk->behaviorPackStack));
        foreach($pk->behaviorPackStack as $v){
            $codec->write(ResourcePackStackEntry::class, $out, $v);
        }
        LE::writeUnsignedShort($out, count($pk->resourcePackStack));
        foreach($pk->resourcePackStack as $v){
            $codec->write(ResourcePackStackEntry::class, $out, $v);
        }
    }
}