<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Map\MapDecoration;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Map\MapImage;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\MapDataFlag;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\ClientboundMapItemDataPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use function count;

class ClientboundMapItemDataCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ClientboundMapItemDataPacket{
        $pk = new ClientboundMapItemDataPacket();
        $pk->mapId = Binary::readLong($in);
        $pk->flags = Binary::readInt($in);
        $hasDecorations = ($pk->flags & MapDataFlag::DECORATION_UPDATE->value) !== 0;
        $hasTexture = ($pk->flags & MapDataFlag::TEXTURE_UPDATE->value) !== 0;
        if(($pk->flags & MapDataFlag::MAP_CREATION->value) !== 0){
            for($i = 0, $count = Binary::readInt($in); $i < $count; ++$i){
                $pk->parentMapIds[] = Binary::readLong($in);
            }
        }
        if($hasDecorations || $hasTexture){
            $pk->scale = Byte::readUnsigned($in);
        }
        if($hasDecorations){
            for($i = 0, $count = Binary::readInt($in); $i < $count; ++$i){
                $pk->decorations[] = $codec->read(MapDecoration::class, $in);
            }
        }
        if($hasTexture){
            $width = Binary::readInt($in);
            $height = Binary::readInt($in);
            $pk->xOffset = Binary::readInt($in);
            $pk->yOffset = Binary::readInt($in);
            $pk->colors = $codec->get(MapImage::class)->read($in, $codec, $width, $height);
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ClientboundMapItemDataPacket);
        Binary::writeLong($out, $pk->mapId);
        Binary::writeInt($out, $pk->flags);
        $hasDecorations = ($pk->flags & MapDataFlag::DECORATION_UPDATE->value) !== 0;
        $hasTexture = ($pk->flags & MapDataFlag::TEXTURE_UPDATE->value) !== 0;
        if(($pk->flags & MapDataFlag::MAP_CREATION->value) !== 0){
            Binary::writeInt($out, count($pk->parentMapIds));
            foreach($pk->parentMapIds as $v){
                Binary::writeLong($out, $v);
            }
        }
        if($hasDecorations || $hasTexture){
            Byte::writeUnsigned($out, $pk->scale);
        }
        if($hasDecorations){
            Binary::writeInt($out, count($pk->decorations));
            foreach($pk->decorations as $v){
                $codec->write(MapDecoration::class, $out, $v);
            }
        }
        if($hasTexture){
            $image = $pk->colors ?? throw new \InvalidArgumentException("Image required");
            Binary::writeInt($out, $image->width);
            Binary::writeInt($out, $image->height);
            Binary::writeInt($out, $pk->xOffset);
            Binary::writeInt($out, $pk->yOffset);
            $codec->write(MapImage::class, $out, $image);
        }
    }
}