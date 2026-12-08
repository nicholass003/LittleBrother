<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\Common\BitSet;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Enum\InputMode;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Enum\PlayMode;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\ItemStackRequest;

class PlayerAuthInputData{

    /**
     * @param list<PlayerBlockActionStopBreak|PlayerBlockActionWithBlockInfo>|null $blockActions
     */
    public function __construct(
        public readonly Vec3 $position,
        public readonly float $pitch,
        public readonly float $yaw,
        public readonly float $headYaw,
        public readonly float $moveVecX,
        public readonly float $moveVecZ,
        public readonly BitSet $inputFlags,
        public readonly InputMode $inputMode,
        public readonly PlayMode $playMode,
        public readonly int $interactionMode,
        public readonly Vec2 $interactRotation,
        public readonly int $tick,
        public readonly Vec3 $delta,
        public readonly ?ItemInteractionData $itemInteractionData,
        public readonly ?ItemStackRequest $itemStackRequest,
        public readonly ?array $blockActions,
        public readonly ?PlayerAuthInputVehicleInfo $vehicleInfo,
        public readonly float $analogMoveVecX,
        public readonly float $analogMoveVecZ,
        public readonly Vec3 $cameraOrientation,
        public readonly Vec2 $rawMove
    ){}
}