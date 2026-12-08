<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\v2168_h4\Serializer\Inventory\StackResponse\ItemStackResponseSlotInfoSerializer;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\Inventory\StackResponse\ItemStackResponseSlotInfo;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol2169 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol2168::buildCodecType()->fork();
        $codec->override(ItemStackResponseSlotInfo::class, new ItemStackResponseSlotInfoSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol2168::build($mc)->fork(ProtocolVersion::v2169, $mc?->__toString() ?? "1.26.45")
            ->overrideCodecType(self::buildCodecType());
    }
}