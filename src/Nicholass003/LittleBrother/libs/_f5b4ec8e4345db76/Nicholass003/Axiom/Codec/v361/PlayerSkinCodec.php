<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v361;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Skin\SkinData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\PlayerSkinPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class PlayerSkinCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : PlayerSkinPacket{
        $pk = new PlayerSkinPacket();
        $pk->uuid = CodecHelper::readUuid($in);
        $skinId = CodecHelper::readString($in);
        $pk->newSkinName = CodecHelper::readString($in);
        $pk->oldSkinName = CodecHelper::readString($in);
        $pk->skin = $codec->get(SkinData::class)->read($in, $codec, $skinId);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PlayerSkinPacket);
        CodecHelper::writeUuid($out, $pk->uuid);
        CodecHelper::writeString($out, $pk->skin->skinId);
        CodecHelper::writeString($out, $pk->newSkinName);
        CodecHelper::writeString($out, $pk->oldSkinName);
        $codec->get(SkinData::class)->write($out, $pk->skin, $codec, false);
    }
}