<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Attribute;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\EntityLink;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\AddEntityPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class AddEntityCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : AddEntityPacket{
        $pk = new AddEntityPacket();
        $pk->actorUniqueId = CodecHelper::readActorUniqueId($in);
        $pk->actorRuntimeId = CodecHelper::readActorRuntimeId($in);
        $pk->type = VarInt::readUnsignedInt($in);
        $pk->position = CodecHelper::readVec3($in);
        $pk->motion = CodecHelper::readVec3($in);
        $pk->pitch = LE::readFloat($in);
        $pk->yaw = LE::readFloat($in);
        $pk->attributes = CodecHelper::readList($in, fn($in) => $codec->read(Attribute::class, $in));
        $pk->metadata = CodecHelper::readList($in, fn($in) => $codec->read(MetadataEntry::class, $in));
        $pk->links = CodecHelper::readList($in, fn($in) => $codec->read(EntityLink::class, $in));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof AddEntityPacket);
        CodecHelper::writeActorUniqueId($out, $pk->actorUniqueId);
        CodecHelper::writeActorRuntimeId($out, $pk->actorRuntimeId);
        VarInt::writeUnsignedInt($out, $pk->type);
        CodecHelper::writeVec3($out, $pk->position);
        CodecHelper::writeVec3($out, $pk->motion);
        LE::writeFloat($out, $pk->pitch);
        LE::writeFloat($out, $pk->yaw);
        CodecHelper::writeList($out, $pk->attributes, fn($out, $v) => $codec->write(Attribute::class, $out, $v));
        CodecHelper::writeList($out, $pk->metadata, fn($out, $v) => $codec->write(MetadataEntry::class, $out, $v));
        CodecHelper::writeList($out, $pk->links, fn($out, $v) => $codec->write(EntityLink::class, $out, $v));
    }
}