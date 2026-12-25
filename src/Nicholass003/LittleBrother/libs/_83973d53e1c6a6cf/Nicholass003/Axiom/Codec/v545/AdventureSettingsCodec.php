<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v545;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\AdventureSettingsPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class AdventureSettingsCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : AdventureSettingsPacket{
        $pk = new AdventureSettingsPacket();
        $pk->flags = VarInt::readUnsignedInt($in);
        $pk->commandPermission = VarInt::readUnsignedInt($in);
        $pk->actionPermissions = VarInt::readUnsignedInt($in);
        $pk->playerPermission = VarInt::readUnsignedInt($in);
        $pk->customStoredPermissions = VarInt::readUnsignedInt($in);
        $pk->targetActorUniqueId = LE::readSignedLong($in);
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof AdventureSettingsPacket);
        VarInt::writeUnsignedInt($out, $pk->flags);
        VarInt::writeUnsignedInt($out, $pk->commandPermission);
        VarInt::writeUnsignedInt($out, $pk->actionPermissions);
        VarInt::writeUnsignedInt($out, $pk->playerPermission);
        VarInt::writeUnsignedInt($out, $pk->customStoredPermissions);
        LE::writeSignedLong($out, $pk->targetActorUniqueId);
    }
}