<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v712;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ResourcePack\BehaviorPackInfoEntry;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackCdnUrl;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackInfoEntry;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\ResourcePacksInfoPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class ResourcePacksInfoCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ResourcePacksInfoPacket{
        $pk = new ResourcePacksInfoPacket();
        $pk->mustAccept = CodecHelper::readBool($in);
        $pk->hasAddons = CodecHelper::readBool($in);
        $pk->hasScripts = CodecHelper::readBool($in);

        $pk->forceServerPacks = CodecHelper::readBool($in);
        $count = LE::readUnsignedShort($in);
        for($i = 0; $i < $count; ++$i){
            $pk->behaviorPackEntries[] = $codec->read(BehaviorPackInfoEntry::class, $in);
        }
        $count = LE::readUnsignedShort($in);
        for($i = 0; $i < $count; ++$i){
            $pk->resourcePackEntries[] = $codec->read(ResourcePackInfoEntry::class, $in);
        }
        $pk->cdnUrls = CodecHelper::readList($in, fn($i) => $codec->read(ResourcePackCdnUrl::class, $i));

        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ResourcePacksInfoPacket);
        CodecHelper::writeBool($out, $pk->mustAccept);
        CodecHelper::writeBool($out, $pk->hasAddons);
        CodecHelper::writeBool($out, $pk->hasScripts);

        CodecHelper::writeBool($out, $pk->forceServerPacks);
        LE::writeUnsignedShort($out, count($pk->behaviorPackEntries));
        foreach($pk->behaviorPackEntries as $entry){
            $codec->write(BehaviorPackInfoEntry::class, $out, $entry);
        }
        LE::writeUnsignedShort($out, count($pk->resourcePackEntries));
        foreach($pk->resourcePackEntries as $entry){
            $codec->write(ResourcePackInfoEntry::class, $out, $entry);
        }

        $urls = $pk->cdnUrls;
        if($urls === []){
            foreach($pk->resourcePackEntries as $entry){
                if($entry->cdnUrl !== ""){
                    $urls[] = new ResourcePackCdnUrl(CodecHelper::uuidToText($entry->packId) . "_" . $entry->version, $entry->cdnUrl);
                }
            }
        }
        CodecHelper::writeList($out, $urls, fn($o, $v) => $codec->write(ResourcePackCdnUrl::class, $o, $v));
    }
}