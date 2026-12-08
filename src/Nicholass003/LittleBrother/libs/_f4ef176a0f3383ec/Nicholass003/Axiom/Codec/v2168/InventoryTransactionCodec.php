<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\v2168;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\Inventory\InventoryTransactionChangedSlotsHack;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\Inventory\TransactionData;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\InventoryTransactionPacket;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class InventoryTransactionCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : InventoryTransactionPacket{
        $pk = new InventoryTransactionPacket();
        $pk->requestId = VarInt::readSignedInt($in);

        $pk->hasLegacySetSlots = CodecHelper::readBool($in);
        $pk->requestChangedSlots = $pk->hasLegacySetSlots ? CodecHelper::readList($in, fn($i) => $codec->read(InventoryTransactionChangedSlotsHack::class, $i)) : [];

        CodecHelper::readDummyOptional($in);
        $pk->hasTransactionData = true;

        $pk->trData = $codec->read(TransactionData::class, $in);

        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof InventoryTransactionPacket);
        VarInt::writeSignedInt($out, $pk->requestId);

        $hasSlots = $pk->hasLegacySetSlots || $pk->requestChangedSlots !== [];
        CodecHelper::writeBool($out, $hasSlots);
        if($hasSlots){
            CodecHelper::writeList($out, $pk->requestChangedSlots, fn($o, $v) => $codec->write(InventoryTransactionChangedSlotsHack::class, $o, $v));
        }

        CodecHelper::writeDummyOptional($out);

        $codec->write(TransactionData::class, $out, $pk->trData);
    }
}