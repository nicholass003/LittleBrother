<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\v844;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\Codec;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\PlayerListEntry;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Skin\SkinData;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Enum\PlayerListType;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\PlayerListPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class PlayerListCodec implements Codec{

    private const WIRE_ADD = 0;
    private const WIRE_REMOVE = 1;

    public function decode(ByteBufferReader $in, CodecType $codec) : PlayerListPacket{
        $pk = new PlayerListPacket();
        $rawType = Byte::readUnsigned($in);
        $pk->type = match($rawType){
            self::WIRE_ADD => PlayerListType::ADD,
            self::WIRE_REMOVE => PlayerListType::REMOVE,
            default => throw new \RuntimeException("Unknown player list type $rawType")
        };
        $count = VarInt::readUnsignedInt($in);
        for($i = 0; $i < $count; ++$i){
            if($pk->type === PlayerListType::ADD){
                $uuid = CodecHelper::readUUID($in);
                $actorUniqueId = CodecHelper::readActorUniqueId($in);
                $username = CodecHelper::readString($in);
                $xboxUserId = CodecHelper::readString($in);
                $platformChatId = CodecHelper::readString($in);
                $buildPlatform = LE::readSignedInt($in);
                $skin = $codec->read(SkinData::class, $in);
                $isTeacher = CodecHelper::readBool($in);
                $isHost = CodecHelper::readBool($in);
                $isSubClient = CodecHelper::readBool($in);
                $color = LE::readUnsignedInt($in);

                $pk->entries[$i] = new PlayerListEntry(
                    $uuid,
                    $actorUniqueId,
                    $username,
                    $xboxUserId,
                    $platformChatId,
                    $buildPlatform,
                    $skin,
                    $isTeacher,
                    $isHost,
                    $isSubClient,
                    $color,
                    null,
                    $pk->type
                );
            }else{
                $uuid = CodecHelper::readUUID($in);
                $pk->entries[$i] = new PlayerListEntry($uuid, type: $pk->type);
            }
        }

        if($pk->type === PlayerListType::ADD){
            for($i = 0; $i < $count; ++$i){
                $verified = CodecHelper::readBool($in);

                $entry = $pk->entries[$i];
                $pk->entries[$i] = new PlayerListEntry(
                    $entry->uuid,
                    $entry->actorUniqueId,
                    $entry->username,
                    $entry->xboxUserId,
                    $entry->platformChatId,
                    $entry->buildPlatform,
                    $entry->skinData,
                    $entry->isTeacher,
                    $entry->isHost,
                    $entry->isSubClient,
                    $entry->color,
                    $verified,
                    $entry->type
                );
            }
        }

        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PlayerListPacket);
        Byte::writeUnsigned($out, match($pk->type){
            PlayerListType::ADD => self::WIRE_ADD,
            PlayerListType::REMOVE => self::WIRE_REMOVE
        });
        VarInt::writeUnsignedInt($out, count($pk->entries));
        foreach($pk->entries as $entry){
            if($pk->type === PlayerListType::ADD){
                CodecHelper::writeUUID($out, $entry->uuid);
                CodecHelper::writeActorUniqueId($out, $entry->actorUniqueId ?? 0);
                CodecHelper::writeString($out, $entry->username ?? "");
                CodecHelper::writeString($out, $entry->xboxUserId ?? "");
                CodecHelper::writeString($out, $entry->platformChatId ?? "");
                LE::writeSignedInt($out, $entry->buildPlatform ?? -1);
                $codec->write(SkinData::class, $out, $entry->skinData);
                CodecHelper::writeBool($out, $entry->isTeacher ?? false);
                CodecHelper::writeBool($out, $entry->isHost ?? false);
                CodecHelper::writeBool($out, $entry->isSubClient ?? false);
                LE::writeUnsignedInt($out, $entry->color ?? 0xFFFFFFFF);
            }else{
                CodecHelper::writeUUID($out, $entry->uuid);
            }
        }

        if($pk->type === PlayerListType::ADD){
            foreach($pk->entries as $entry){
                CodecHelper::writeBool($out, $entry->skinVerified ?? true);
            }
        }
    }
}