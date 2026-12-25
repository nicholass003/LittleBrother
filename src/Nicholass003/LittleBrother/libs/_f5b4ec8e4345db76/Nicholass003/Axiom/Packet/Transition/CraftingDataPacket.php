<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Recipe\RecipeWithTypeId;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class CraftingDataPacket implements Packet{

    public const ID = PacketIds::CRAFTING_DATA;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @var list<RecipeWithTypeId> */
    public array $recipes = [];
    public bool $cleanRecipes;
}