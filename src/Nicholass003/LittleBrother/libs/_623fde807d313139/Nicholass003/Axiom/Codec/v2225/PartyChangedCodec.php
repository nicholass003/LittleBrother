<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2225;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\PlayerPartyInfo;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\PartyChangedPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class PartyChangedCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : PartyChangedPacket{
        $pk = new PartyChangedPacket();
        $pk->partyInfo = CodecHelper::readOptional($in, fn(ByteBufferReader $in) => $codec->read(PlayerPartyInfo::class, $in));
        // keep the legacy fields populated so the packet can be translated to older protocols
        $pk->partyId = $pk->partyInfo?->partyId ?? '';
        $pk->partyLeader = $pk->partyInfo?->partyLeader ?? false;
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof PartyChangedPacket);
        $info = $pk->partyInfo ?? ($pk->partyId !== '' ? new PlayerPartyInfo($pk->partyId, $pk->partyLeader) : null);
        CodecHelper::writeOptional($out, $info, fn(ByteBufferWriter $out, PlayerPartyInfo $v) => $codec->write(PlayerPartyInfo::class, $out, $v));
    }
}