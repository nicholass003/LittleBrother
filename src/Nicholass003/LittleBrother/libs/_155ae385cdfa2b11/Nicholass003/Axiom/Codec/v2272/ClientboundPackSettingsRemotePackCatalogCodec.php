<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackSettingsPack;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ClientboundPackSettingsRemotePackCatalogPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class ClientboundPackSettingsRemotePackCatalogCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ClientboundPackSettingsRemotePackCatalogPacket{
        $pk = new ClientboundPackSettingsRemotePackCatalogPacket();
        $pk->packs = CodecHelper::readList($in, fn($in) => $codec->read(RemotePackSettingsPack::class, $in));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ClientboundPackSettingsRemotePackCatalogPacket);
        CodecHelper::writeList($out, $pk->packs, fn($out, $v) => $codec->write(RemotePackSettingsPack::class, $out, $v));
    }
}