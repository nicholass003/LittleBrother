<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v282;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\PlayerListEntry;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Skin\SkinData;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\PlayerListType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\PlayerListPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use function count;

class PlayerListCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : PlayerListPacket{
        $pk = new PlayerListPacket();
        $pk->type = PlayerListType::fromOrdinal(Byte::readUnsigned($in));
        $count = VarInt::readUnsignedInt($in);
        for($i = 0; $i < $count; ++$i){
            if($pk->type === PlayerListType::ADD){
                $uuid = CodecHelper::readUUID($in);
                $actorUniqueId = CodecHelper::readActorUniqueId($in);
                $username = CodecHelper::readString($in);
                $thirdPartyName = CodecHelper::readString($in);
                $platformId = VarInt::readSignedInt($in);
                $skin = $codec->read(SkinData::class, $in);
                $xboxUserId = CodecHelper::readString($in);
                $platformChatId = CodecHelper::readString($in);

                $pk->entries[$i] = new PlayerListEntry(
                    $uuid,
                    $actorUniqueId,
                    $username,
                    $xboxUserId,
                    $platformChatId,
                    null,
                    $skin,
                    null,
                    null,
                    null,
                    null,
                    null,
                    $pk->type,
                    thirdPartyName: $thirdPartyName,
                    platformId: $platformId
                );
            }else{
                $uuid = CodecHelper::readUUID($in);
                $pk->entries[$i] = new PlayerListEntry($uuid, type: $pk->type);
            }
        }

        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PlayerListPacket);
        Byte::writeUnsigned($out, $pk->type->toOrdinal());
        VarInt::writeUnsignedInt($out, count($pk->entries));
        foreach($pk->entries as $entry){
            if($pk->type === PlayerListType::ADD){
                CodecHelper::writeUUID($out, $entry->uuid);
                CodecHelper::writeActorUniqueId($out, $entry->actorUniqueId ?? 0);
                CodecHelper::writeString($out, $entry->username ?? "");
                CodecHelper::writeString($out, $entry->thirdPartyName ?? "");
                VarInt::writeSignedInt($out, $entry->platformId ?? 0);
                $codec->write(SkinData::class, $out, $entry->skinData);
                CodecHelper::writeString($out, $entry->xboxUserId ?? "");
                CodecHelper::writeString($out, $entry->platformChatId ?? "");
            }else{
                CodecHelper::writeUUID($out, $entry->uuid);
            }
        }
    }
}