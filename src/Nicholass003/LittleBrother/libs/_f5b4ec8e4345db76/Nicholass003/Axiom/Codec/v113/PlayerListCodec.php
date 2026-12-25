<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v113;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Transition\PlayerListEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\PlayerListType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\PlayerListPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use function count;

class PlayerListCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : PlayerListPacket{
        $pk = new PlayerListPacket();
        $pk->type = PlayerListType::fromOrdinal(Byte::readUnsigned($in));
        for($i = 0, $count = VarInt::readUnsignedInt($in); $i < $count; ++$i){
            $pk->entries[] = $pk->type === PlayerListType::ADD ? $codec->read(PlayerListEntry::class, $in) : new PlayerListEntry(CodecHelper::readUuid($in));
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PlayerListPacket);
        Byte::writeUnsigned($out, $pk->type->toOrdinal());
        VarInt::writeUnsignedInt($out, count($pk->entries));
        foreach($pk->entries as $entry){
            if($pk->type === PlayerListType::ADD){
                $codec->write(PlayerListEntry::class, $out, $entry);
            }else{
                CodecHelper::writeUuid($out, $entry->uuid);
            }
        }
    }
}