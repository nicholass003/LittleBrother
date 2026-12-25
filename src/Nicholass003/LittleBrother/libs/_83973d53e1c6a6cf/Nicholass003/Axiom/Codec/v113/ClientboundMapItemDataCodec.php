<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Map\MapDecoration;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Map\MapImage;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\MapDataFlag;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ClientboundMapItemDataPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class ClientboundMapItemDataCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ClientboundMapItemDataPacket{
        $pk = new ClientboundMapItemDataPacket();
        $pk->mapId = CodecHelper::readActorUniqueId($in);
        $pk->flags = VarInt::readUnsignedInt($in);
        $hasDecorations = ($pk->flags & MapDataFlag::DECORATION_UPDATE->value) !== 0;
        $hasTexture = ($pk->flags & MapDataFlag::TEXTURE_UPDATE->value) !== 0;
        if(($pk->flags & MapDataFlag::MAP_CREATION->value) !== 0){
            $pk->parentMapIds = CodecHelper::readList($in, CodecHelper::readActorUniqueId(...));
        }
        if($hasDecorations || $hasTexture){
            $pk->scale = Byte::readUnsigned($in);
        }
        if($hasDecorations){
            $pk->decorations = CodecHelper::readList($in, fn($in) => $codec->read(MapDecoration::class, $in));
        }
        if($hasTexture){
            $width = VarInt::readSignedInt($in);
            $height = VarInt::readSignedInt($in);
            $pk->xOffset = VarInt::readSignedInt($in);
            $pk->yOffset = VarInt::readSignedInt($in);
            $pk->colors = $codec->get(MapImage::class)->read($in, $codec, $width, $height);
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ClientboundMapItemDataPacket);
        CodecHelper::writeActorUniqueId($out, $pk->mapId);
        VarInt::writeUnsignedInt($out, $pk->flags);
        $hasDecorations = ($pk->flags & MapDataFlag::DECORATION_UPDATE->value) !== 0;
        $hasTexture = ($pk->flags & MapDataFlag::TEXTURE_UPDATE->value) !== 0;
        if(($pk->flags & MapDataFlag::MAP_CREATION->value) !== 0){
            CodecHelper::writeList($out, $pk->parentMapIds, CodecHelper::writeActorUniqueId(...));
        }
        if($hasDecorations || $hasTexture){
            Byte::writeUnsigned($out, $pk->scale);
        }
        if($hasDecorations){
            CodecHelper::writeList($out, $pk->decorations, fn($out, $v) => $codec->write(MapDecoration::class, $out, $v));
        }
        if($hasTexture){
            $image = $pk->colors ?? throw new \InvalidArgumentException("Image required");
            VarInt::writeSignedInt($out, $image->width);
            VarInt::writeSignedInt($out, $image->height);
            VarInt::writeSignedInt($out, $pk->xOffset);
            VarInt::writeSignedInt($out, $pk->yOffset);
            $codec->write(MapImage::class, $out, $image);
        }
    }
}