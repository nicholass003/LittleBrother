<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet\Legacy;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet\Packet;

/** @since v41 */
class CraftingEventPacket implements Packet{

    public const ID = PacketIds::CRAFTING_EVENT;
    public const RECIPIENT = PacketRecipient::SERVER;

    public int $windowId;
    public int $type;
    public string $id;
    /** @var ItemStack[] */
    public array $input = [];
    /** @var ItemStack[] */
    public array $output = [];
}