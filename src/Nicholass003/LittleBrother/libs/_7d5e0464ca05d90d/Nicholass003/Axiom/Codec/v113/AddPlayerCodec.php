<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\AddPlayerPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class AddPlayerCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : AddPlayerPacket{
        $pk = new AddPlayerPacket();
        $pk->uuid = CodecHelper::readUuid($in);
        $pk->username = CodecHelper::readString($in);
        $pk->actorUniqueId = CodecHelper::readActorUniqueId($in);
        $pk->actorRuntimeId = CodecHelper::readActorRuntimeId($in);
        $pk->position = CodecHelper::readVec3($in);
        $pk->motion = CodecHelper::readVec3($in);
        $pk->pitch = LE::readFloat($in);
        $pk->headYaw = LE::readFloat($in);
        $pk->yaw = LE::readFloat($in);
        $pk->item = $codec->read(ItemStack::class, $in);
        $pk->metadata = CodecHelper::readList($in, fn($in) => $codec->read(MetadataEntry::class, $in));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof AddPlayerPacket);
        CodecHelper::writeUuid($out, $pk->uuid);
        CodecHelper::writeString($out, $pk->username);
        CodecHelper::writeActorUniqueId($out, $pk->actorUniqueId);
        CodecHelper::writeActorRuntimeId($out, $pk->actorRuntimeId);
        CodecHelper::writeVec3($out, $pk->position);
        CodecHelper::writeVec3($out, $pk->motion);
        LE::writeFloat($out, $pk->pitch);
        LE::writeFloat($out, $pk->headYaw);
        LE::writeFloat($out, $pk->yaw);
        $codec->write(ItemStack::class, $out, $pk->item);
        CodecHelper::writeList($out, $pk->metadata, fn($out, $v) => $codec->write(MetadataEntry::class, $out, $v));
    }
}