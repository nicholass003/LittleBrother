<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v844;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Inventory\InventoryTransactionChangedSlotsHack;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Inventory\TransactionData;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\InventoryTransactionPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class InventoryTransactionCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : InventoryTransactionPacket{
        $pk = new InventoryTransactionPacket();
        $pk->requestId = VarInt::readSignedInt($in);
        $pk->requestChangedSlots = [];
        if($pk->requestId < -1 && ($pk->requestId & 1) === 0){
            $pk->requestChangedSlots = CodecHelper::readList($in, fn($i) => $codec->read(InventoryTransactionChangedSlotsHack::class, $i));
        }
        $pk->trData = $codec->read(TransactionData::class, $in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof InventoryTransactionPacket);
        VarInt::writeSignedInt($out, $pk->requestId);
        if($pk->requestId < -1 && ($pk->requestId & 1) === 0){
            CodecHelper::writeList($out, $pk->requestChangedSlots, fn($o, $v) => $codec->write(InventoryTransactionChangedSlotsHack::class, $o, $v));
        }
        $codec->write(TransactionData::class, $out, $pk->trData);
    }
}