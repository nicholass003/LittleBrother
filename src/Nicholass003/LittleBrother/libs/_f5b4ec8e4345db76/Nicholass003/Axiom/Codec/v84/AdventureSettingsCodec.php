<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\AdventureSettingsPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class AdventureSettingsCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : AdventureSettingsPacket{
        $pk = new AdventureSettingsPacket();
        $pk->flags = Binary::readInt($in);
        $pk->userPermission = Binary::readInt($in);
        $pk->globalPermission = Binary::readInt($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof AdventureSettingsPacket);
        Binary::writeInt($out, $pk->flags);
        Binary::writeInt($out, $pk->userPermission);
        Binary::writeInt($out, $pk->globalPermission);
    }
}