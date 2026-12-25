<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class CraftingEventPacket implements Packet{

    public const ID = PacketIds::CRAFTING_EVENT;
    public const RECIPIENT = PacketRecipient::SERVER;

    public int $windowId;
    public int $windowType;
    public string $recipeUuid;
    /** @var list<ItemStack> */
    public array $input = [];
    /** @var list<ItemStack> */
    public array $output = [];
}