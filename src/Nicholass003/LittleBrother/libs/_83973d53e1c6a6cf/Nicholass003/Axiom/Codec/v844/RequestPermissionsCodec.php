<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v844;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\PlayerPermissions;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\RequestPermissionsPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class RequestPermissionsCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : RequestPermissionsPacket{
        $pk = new RequestPermissionsPacket();
        $pk->targetActorUniqueId = LE::readSignedLong($in);
        $pk->playerPermission = PlayerPermissions::fromPacket(VarInt::readSignedInt($in));
        $pk->customFlags = LE::readUnsignedShort($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof RequestPermissionsPacket);
        LE::writeSignedLong($out, $pk->targetActorUniqueId);
        VarInt::writeSignedInt($out, $pk->playerPermission->toPacket());
        LE::writeUnsignedShort($out, $pk->customFlags);
    }
}