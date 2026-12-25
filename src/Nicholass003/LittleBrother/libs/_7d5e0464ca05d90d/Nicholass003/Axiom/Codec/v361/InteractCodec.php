<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v361;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\InteractAction;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\InteractPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class InteractCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : InteractPacket{
        $pk = new InteractPacket();
        $pk->action = InteractAction::fromPacket(Byte::readUnsigned($in));
        $pk->targetActorRuntimeId = CodecHelper::readActorRuntimeId($in);
        if($pk->action === InteractAction::MOUSEOVER){
            $pk->position = CodecHelper::readVec3($in);
        }elseif($pk->action === InteractAction::LEAVE_VEHICLE){
            $pk->position = new Vec3(0.0, 0.0, 0.0);
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof InteractPacket);
        Byte::writeUnsigned($out, $pk->action->toPacket());
        CodecHelper::writeActorRuntimeId($out, $pk->targetActorRuntimeId);
        if($pk->action === InteractAction::MOUSEOVER){
            CodecHelper::writeVec3($out, $pk->position);
        }
    }
}