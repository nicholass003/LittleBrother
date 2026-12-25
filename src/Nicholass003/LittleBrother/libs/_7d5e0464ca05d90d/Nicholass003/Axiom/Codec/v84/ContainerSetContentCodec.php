<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ContainerSetContentPacket;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use function count;

class ContainerSetContentCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ContainerSetContentPacket{
        $pk = new ContainerSetContentPacket();
        $pk->windowId = Byte::readUnsigned($in);
        for($i = 0, $count = Binary::readShort($in); $i < $count; ++$i){
            $pk->slots[] = $codec->read(ItemStack::class, $in);
        }
        if($in->getUnreadLength() > 0){
            for($i = 0, $count = Binary::readShort($in); $i < $count; ++$i){
                $pk->hotbar[] = Binary::readInt($in);
            }
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ContainerSetContentPacket);
        Byte::writeUnsigned($out, $pk->windowId);
        Binary::writeShort($out, count($pk->slots));
        foreach($pk->slots as $v){
            $codec->write(ItemStack::class, $out, $v);
        }
        Binary::writeShort($out, count($pk->hotbar));
        foreach($pk->hotbar as $v){
            Binary::writeInt($out, $v);
        }
    }
}