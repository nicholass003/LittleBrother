<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v41\Serializer;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Legacy\PlayerListEntry;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/PlayerListPacket.php
 *
 * @since v41
 */
class PlayerListEntrySerializer implements SerializerInterface{
    use StatelessForkable;

    public function read(ByteBufferReader $in, CodecType $codec) : PlayerListEntry{
        return new PlayerListEntry(Binary::readUUID($in), Binary::readLong($in), Binary::readString($in), Binary::readString($in), Binary::readString($in));
    }

    public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
        assert($data instanceof PlayerListEntry);
        Binary::writeUUID($out, $data->uuid);
        Binary::writeLong($out, $data->eid);
        Binary::writeString($out, $data->username);
        Binary::writeString($out, $data->skinName);
        Binary::writeString($out, $data->skin);
    }
}