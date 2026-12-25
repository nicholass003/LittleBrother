<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStackWrapper;

/** @deprecated v630 */
class CraftingEventPacket implements Packet{

    public const ID = PacketIds::CRAFTING_EVENT;
    public const RECIPIENT = PacketRecipient::SERVER;

    public int $windowId;
    public int $windowType;
    public string $recipeUuid;
    /** @var list<ItemStackWrapper> */
    public array $input = [];
    /** @var list<ItemStackWrapper> */
    public array $output = [];
}