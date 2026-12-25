<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\DataStore\DataStoreUpdate;

class ServerboundDataStorePacket implements Packet{

    public const ID = PacketIds::SERVERBOUND_DATA_STORE;
    public const RECIPIENT = PacketRecipient::SERVER;

    public DataStoreUpdate $update;
}