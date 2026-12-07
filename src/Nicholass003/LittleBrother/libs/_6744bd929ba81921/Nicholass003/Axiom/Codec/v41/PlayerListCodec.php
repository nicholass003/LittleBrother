<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\v41;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Legacy\PlayerListEntry;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\PlayerListPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\BE;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/PlayerListPacket.php
 *
 * @since v41
 */
class PlayerListCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : PlayerListPacket{
        $pk = new PlayerListPacket();
        $pk->type = Binary::readByte($in);
        $count = BE::readUnsignedInt($in);
        for($i = 0; $i < $count; ++$i){
            //an added player is described, a removed one is only its UUID
            $pk->entries[] = $pk->type === PlayerListPacket::TYPE_ADD ? $codec->read(PlayerListEntry::class, $in) : Binary::readUUID($in);
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PlayerListPacket);
        Binary::writeByte($out, $pk->type);
        BE::writeUnsignedInt($out, count($pk->entries));
        foreach($pk->entries as $entry){
            if($pk->type === PlayerListPacket::TYPE_ADD){
                $codec->write(PlayerListEntry::class, $out, $entry);
            }else{
                Binary::writeUUID($out, $entry);
            }
        }
    }
}