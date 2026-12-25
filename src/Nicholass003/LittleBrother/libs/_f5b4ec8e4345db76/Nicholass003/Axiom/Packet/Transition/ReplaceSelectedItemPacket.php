<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;

/**
 * @since v81
 * @deprecated v92
 */
class ReplaceSelectedItemPacket implements Packet{

    public const ID = PacketIds::REPLACE_SELECTED_ITEM;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public ItemStack $item;
}