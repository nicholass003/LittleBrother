<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v390;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\TransactionData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\InventoryTransactionPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class InventoryTransactionCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : InventoryTransactionPacket{
        $pk = new InventoryTransactionPacket();
        $pk->trData = $codec->read(TransactionData::class, $in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof InventoryTransactionPacket);
        $codec->write(TransactionData::class, $out, $pk->trData);
    }
}