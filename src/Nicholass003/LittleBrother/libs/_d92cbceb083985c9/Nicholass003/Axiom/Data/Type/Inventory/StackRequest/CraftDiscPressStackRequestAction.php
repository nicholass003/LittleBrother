<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Enum\ItemStackRequestActionType;

/** @since v2259 */
class CraftDiscPressStackRequestAction extends ItemStackRequestAction{

    public function __construct(
        public readonly string $trackSoundEventId,
        public readonly int $numCrafts
    ){
        parent::__construct(ItemStackRequestActionType::CRAFTING_DISC_PRESS);
    }
}