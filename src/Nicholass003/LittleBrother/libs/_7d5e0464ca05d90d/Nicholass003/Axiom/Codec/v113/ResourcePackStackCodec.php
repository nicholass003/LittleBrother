<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackStackEntry;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ResourcePackStackPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class ResourcePackStackCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ResourcePackStackPacket{
        $pk = new ResourcePackStackPacket();
        $pk->mustAccept = CodecHelper::readBool($in);
        $pk->behaviorPackStack = CodecHelper::readList($in, fn($in) => $codec->read(ResourcePackStackEntry::class, $in));
        $pk->resourcePackStack = CodecHelper::readList($in, fn($in) => $codec->read(ResourcePackStackEntry::class, $in));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ResourcePackStackPacket);
        CodecHelper::writeBool($out, $pk->mustAccept);
        CodecHelper::writeList($out, $pk->behaviorPackStack, fn($out, $v) => $codec->write(ResourcePackStackEntry::class, $out, $v));
        CodecHelper::writeList($out, $pk->resourcePackStack, fn($out, $v) => $codec->write(ResourcePackStackEntry::class, $out, $v));
    }
}