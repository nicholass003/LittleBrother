<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v2168;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Score\ScorePacketEntry;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Enum\ScorePacketEntryType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Enum\SetScorePacketType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\SetScorePacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use function array_filter;
use function count;

class SetScoreCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : SetScorePacket{
        $pk = new SetScorePacket();
        $pk->entries = CodecHelper::readList($in, fn($i) => $codec->read(ScorePacketEntry::class, $i));
        // older protocols carry a single type per packet; a list made up of removals only is a removal packet
        $removals = array_filter($pk->entries, fn(ScorePacketEntry $entry) => $entry->type === ScorePacketEntryType::REMOVE);
        $pk->type = $pk->entries !== [] && count($removals) === count($pk->entries) ? SetScorePacketType::REMOVE : SetScorePacketType::CHANGE;
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof SetScorePacket);
        CodecHelper::writeList($out, $pk->entries, fn($o, $v) => $codec->write(ScorePacketEntry::class, $o, $v));
    }
}