<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v408;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Experiments;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackStackEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\ResourcePackStackPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class ResourcePackStackCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ResourcePackStackPacket{
        $pk = new ResourcePackStackPacket();
        $pk->mustAccept = CodecHelper::readBool($in);

        $pk->behaviorPackStack = CodecHelper::readList($in, fn($i) => $codec->read(ResourcePackStackEntry::class, $i));
        $pk->resourcePackStack = CodecHelper::readList($in, fn($i) => $codec->read(ResourcePackStackEntry::class, $i));

        $pk->experimental = CodecHelper::readBool($in);
        $pk->baseGameVersion = CodecHelper::readString($in);
        $pk->experiments = new Experiments([], $pk->experimental);

        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ResourcePackStackPacket);
        CodecHelper::writeBool($out, $pk->mustAccept);

        CodecHelper::writeList($out, $pk->behaviorPackStack, fn($o, $v) => $codec->write(ResourcePackStackEntry::class, $o, $v));
        CodecHelper::writeList($out, $pk->resourcePackStack, fn($o, $v) => $codec->write(ResourcePackStackEntry::class, $o, $v));

        CodecHelper::writeBool($out, $pk->experimental || $pk->experiments->experiments !== []);
        CodecHelper::writeString($out, $pk->baseGameVersion);
    }
}