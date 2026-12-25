<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v282;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v545\AdventureSettingsCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\AbilitiesData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\EntityLink;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\PropertySyncData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\AddPlayerPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\AdventureSettingsPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\UpdateAbilitiesPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;
use function count;

class AddPlayerCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : AddPlayerPacket{
        $pk = new AddPlayerPacket();
        $pk->uuid = CodecHelper::readUuid($in);
        $pk->username = CodecHelper::readString($in);
        $pk->thirdPartyName = CodecHelper::readString($in);
        $pk->platformId = VarInt::readSignedInt($in);
        $pk->actorUniqueId = CodecHelper::readActorUniqueId($in);
        $pk->actorRuntimeId = CodecHelper::readActorRuntimeId($in);
        $pk->platformChatId = CodecHelper::readString($in);
        $pk->position = CodecHelper::readVec3($in);
        $pk->motion = CodecHelper::readVec3Nullable($in);
        $pk->pitch = LE::readFloat($in);
        $pk->yaw = LE::readFloat($in);
        $pk->headYaw = LE::readFloat($in);
        $pk->item = $codec->read(ItemStackWrapper::class, $in);
        $pk->metadata = CodecHelper::readList($in, fn($i) => $codec->read(MetadataEntry::class, $i));
        $pk->syncedProperties = new PropertySyncData([], []);

        $adventureSettingsCodec = new AdventureSettingsCodec();
        $pk->adventureSettingsPacket = $adventureSettingsCodec->decode($in, $codec);
        $pk->abilitiesPacket = new UpdateAbilitiesPacket();
        $pk->abilitiesPacket->data = new AbilitiesData(
            commandPermission: $pk->adventureSettingsPacket->commandPermission,
            playerPermission: $pk->adventureSettingsPacket->playerPermission,
            targetActorUniqueId: $pk->actorUniqueId,
            abilityLayers: []
        );

        $linkCount = VarInt::readUnsignedInt($in);
        for($i = 0; $i < $linkCount; ++$i){
            $pk->links[] = $codec->read(EntityLink::class, $in);
        }

        $pk->deviceId = CodecHelper::readString($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof AddPlayerPacket);
        CodecHelper::writeUuid($out, $pk->uuid);
        CodecHelper::writeString($out, $pk->username);
        CodecHelper::writeString($out, $pk->thirdPartyName);
        VarInt::writeSignedInt($out, $pk->platformId);
        CodecHelper::writeActorUniqueId($out, $pk->actorUniqueId ?? $pk->abilitiesPacket->data->targetActorUniqueId);
        CodecHelper::writeActorRuntimeId($out, $pk->actorRuntimeId);
        CodecHelper::writeString($out, $pk->platformChatId);
        CodecHelper::writeVec3($out, $pk->position);
        CodecHelper::writeVec3Nullable($out, $pk->motion);
        LE::writeFloat($out, $pk->pitch);
        LE::writeFloat($out, $pk->yaw);
        LE::writeFloat($out, $pk->headYaw);
        $codec->write(ItemStackWrapper::class, $out, $pk->item);
        CodecHelper::writeList($out, $pk->metadata, fn($o, $v) => $codec->write(MetadataEntry::class, $o, $v));

        $adventureSettingsPacket = $pk->adventureSettingsPacket;
        if($adventureSettingsPacket === null){
            $adventureSettingsPacket = new AdventureSettingsPacket();
            $adventureSettingsPacket->commandPermission = $pk->abilitiesPacket->data->commandPermission;
            $adventureSettingsPacket->playerPermission = $pk->abilitiesPacket->data->playerPermission;
            $adventureSettingsPacket->targetActorUniqueId = $pk->abilitiesPacket->data->targetActorUniqueId;
        }
        $adventureSettingsCodec = new AdventureSettingsCodec();
        $adventureSettingsCodec->encode($out, $adventureSettingsPacket, $codec);

        VarInt::writeUnsignedInt($out, count($pk->links));
        foreach($pk->links as $link){
            $codec->write(EntityLink::class, $out, $link);
        }

        CodecHelper::writeString($out, $pk->deviceId);
    }
}