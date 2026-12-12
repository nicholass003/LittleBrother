<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\PlayerToggleArmorVisibilityRequestPacket;

class PlayerToggleArmorVisibilityRequestCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : PlayerToggleArmorVisibilityRequestPacket{
        $pk = new PlayerToggleArmorVisibilityRequestPacket();
        $pk->hideArmor = CodecHelper::readBool($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PlayerToggleArmorVisibilityRequestPacket);
        CodecHelper::writeBool($out, $pk->hideArmor);
    }
}