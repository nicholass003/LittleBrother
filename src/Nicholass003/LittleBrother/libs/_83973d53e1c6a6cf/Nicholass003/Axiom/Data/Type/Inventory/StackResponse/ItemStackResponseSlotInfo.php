<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Inventory\StackResponse;

class ItemStackResponseSlotInfo{

    public function __construct(
        public readonly int $slot,
        public readonly int $hotbarSlot,
        public readonly int $count,
        public readonly ?int $itemStackId,
        /** @since v422 */
        public readonly string $customName,
        /** @since v766 */
        public readonly ?string $filteredCustomName,
        /** @since v428 */
        public readonly int $durabilityCorrection
    ){}
}