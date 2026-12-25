<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v557\Serializer\Inventory\FullContainerNameSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v557\Serializer\Inventory\InventoryTransactionChangedSlotsHackSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v557\Serializer\Inventory\ItemInteractionDataSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\FullContainerName;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\InventoryTransactionChangedSlotsHack;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemInteractionData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\UpdateClientInputLocksPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol557 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol560::buildCodecType()->fork();
        $codec->override(FullContainerName::class, new FullContainerNameSerializer());
        $codec->override(InventoryTransactionChangedSlotsHack::class, new InventoryTransactionChangedSlotsHackSerializer());
        $codec->override(ItemInteractionData::class, new ItemInteractionDataSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol560::build()->fork(ProtocolVersion::v557, $mc?->__toString() ?? "1.19.40")
            ->remove(UpdateClientInputLocksPacket::ID)
            ->overrideCodecType(self::buildCodecType());
    }
}