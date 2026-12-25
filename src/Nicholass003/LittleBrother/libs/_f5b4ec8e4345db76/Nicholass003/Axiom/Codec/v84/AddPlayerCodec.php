<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\AddPlayerPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class AddPlayerCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : AddPlayerPacket{
        $pk = new AddPlayerPacket();
        $pk->uuid = Binary::readUUID($in);
        $pk->username = Binary::readString($in);
        $pk->actorRuntimeId = Binary::readLong($in);
        $pk->actorUniqueId = $pk->actorRuntimeId;
        $pk->position = $codec->read(Vec3::class, $in);
        $pk->motion = $codec->read(Vec3::class, $in);
        $pk->yaw = Binary::readFloat($in);
        $pk->headYaw = Binary::readFloat($in);
        $pk->pitch = Binary::readFloat($in);
        $pk->item = $codec->read(ItemStack::class, $in);
        while(($entry = $codec->read(MetadataEntry::class, $in)) !== null){
            $pk->metadata[] = $entry;
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof AddPlayerPacket);
        Binary::writeUUID($out, $pk->uuid);
        Binary::writeString($out, $pk->username);
        Binary::writeLong($out, $pk->actorRuntimeId);
        $codec->write(Vec3::class, $out, $pk->position);
        $codec->write(Vec3::class, $out, $pk->motion);
        Binary::writeFloat($out, $pk->yaw);
        Binary::writeFloat($out, $pk->headYaw);
        Binary::writeFloat($out, $pk->pitch);
        $codec->write(ItemStack::class, $out, $pk->item);
        foreach($pk->metadata as $entry){
            $codec->write(MetadataEntry::class, $out, $entry);
        }
        $codec->write(MetadataEntry::class, $out, null);
    }
}