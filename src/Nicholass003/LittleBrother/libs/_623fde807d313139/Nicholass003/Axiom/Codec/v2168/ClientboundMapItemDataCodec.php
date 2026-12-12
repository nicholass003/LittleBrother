<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2168;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Map\MapDataFlags;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Map\MapDecoration;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Map\MapImage;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Map\MapTrackedObject;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Enum\MapDataFlag;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\ClientboundMapItemDataPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

/**
 * v2168: every section is an optional; the flag field of older protocols is no longer on the wire.
 */
class ClientboundMapItemDataCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ClientboundMapItemDataPacket{
        $pk = new ClientboundMapItemDataPacket();
        $pk->mapId = CodecHelper::readActorUniqueId($in);
        $pk->dimensionId = Byte::readUnsigned($in);
        $pk->isLocked = CodecHelper::readBool($in);
        $pk->origin = CodecHelper::readSignedBlockPosition($in);

        $pk->parentMapIds = CodecHelper::readOptional($in, fn(ByteBufferReader $in) => CodecHelper::readList($in, CodecHelper::readActorUniqueId(...)));
        $pk->scale = CodecHelper::readOptional($in, Byte::readUnsigned(...));
        $pk->trackedEntities = CodecHelper::readOptional($in, fn(ByteBufferReader $in) => CodecHelper::readList($in, fn(ByteBufferReader $in) => $codec->read(MapTrackedObject::class, $in)));
        $pk->decorations = CodecHelper::readOptional($in, fn(ByteBufferReader $in) => CodecHelper::readList($in, fn(ByteBufferReader $in) => $codec->read(MapDecoration::class, $in)));

        $width = CodecHelper::readOptional($in, VarInt::readSignedInt(...));
        $height = CodecHelper::readOptional($in, VarInt::readSignedInt(...));
        $pk->xOffset = CodecHelper::readOptional($in, VarInt::readSignedInt(...));
        $pk->yOffset = CodecHelper::readOptional($in, VarInt::readSignedInt(...));
        $pk->colors = CodecHelper::readOptional($in, function(ByteBufferReader $in) use ($codec, $width, $height) : MapImage{
            if($width === null || $height === null){
                throw new \RuntimeException("Map colours require both width and height");
            }
            $count = VarInt::readUnsignedInt($in);
            if($count !== $width * $height){
                throw new \RuntimeException("Expected pixel count " . ($width * $height) . ", got $count");
            }
            return $codec->get(MapImage::class)->read($in, $codec, $width, $height);
        });

        //kept so that older protocols, which need the flag field, can re-encode the packet
        $flags = ($pk->parentMapIds !== null ? MapDataFlag::MAP_CREATION->value : 0)
            | ($pk->trackedEntities !== null || $pk->decorations !== null ? MapDataFlag::DECORATION_UPDATE->value : 0)
            | ($pk->colors !== null ? MapDataFlag::TEXTURE_UPDATE->value : 0);
        $pk->type = new MapDataFlags($flags);

        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ClientboundMapItemDataPacket);
        CodecHelper::writeActorUniqueId($out, $pk->mapId);
        Byte::writeUnsigned($out, $pk->dimensionId);
        CodecHelper::writeBool($out, $pk->isLocked);
        CodecHelper::writeSignedBlockPosition($out, $pk->origin);

        CodecHelper::writeOptional($out, $pk->parentMapIds, fn(ByteBufferWriter $out, array $ids) => CodecHelper::writeList($out, $ids, CodecHelper::writeActorUniqueId(...)));
        CodecHelper::writeOptional($out, $pk->scale, Byte::writeUnsigned(...));
        CodecHelper::writeOptional($out, $pk->trackedEntities, fn(ByteBufferWriter $out, array $list) => CodecHelper::writeList($out, $list, fn(ByteBufferWriter $out, MapTrackedObject $v) => $codec->write(MapTrackedObject::class, $out, $v)));
        CodecHelper::writeOptional($out, $pk->decorations, fn(ByteBufferWriter $out, array $list) => CodecHelper::writeList($out, $list, fn(ByteBufferWriter $out, MapDecoration $v) => $codec->write(MapDecoration::class, $out, $v)));

        CodecHelper::writeOptional($out, $pk->colors?->width, VarInt::writeSignedInt(...));
        CodecHelper::writeOptional($out, $pk->colors?->height, VarInt::writeSignedInt(...));
        CodecHelper::writeOptional($out, $pk->xOffset, VarInt::writeSignedInt(...));
        CodecHelper::writeOptional($out, $pk->yOffset, VarInt::writeSignedInt(...));
        CodecHelper::writeOptional($out, $pk->colors, function(ByteBufferWriter $out, MapImage $image) use ($codec) : void{
            VarInt::writeUnsignedInt($out, $image->width * $image->height);
            $codec->write(MapImage::class, $out, $image);
        });
    }
}