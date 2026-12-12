<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol860 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        return Protocol859::buildCodecType()->fork();
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol859::build()->fork(ProtocolVersion::v860, $mc?->__toString() ?? "1.21.124");
    }
}