<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Common\BitSet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\ItemStackRequest;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\InputMode;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\PlayMode;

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
        /** @since v527 */
        public readonly int $interactionMode,
        /** @since v748 */
        public readonly Vec2 $interactRotation,
        /** @since v419 */
        public readonly int $tick,
        /** @since v419 */
        public readonly Vec3 $delta,
        /** @since v428 */
        public readonly ?ItemInteractionData $itemInteractionData,
        /** @since v428 */
        public readonly ?ItemStackRequest $itemStackRequest,
        /** @since v428 */
        public readonly ?array $blockActions,
        /** @since v649 */
        public readonly ?PlayerAuthInputVehicleInfo $vehicleInfo,
        /** @since v575 */
        public readonly float $analogMoveVecX,
        /** @since v575 */
        public readonly float $analogMoveVecZ,
        /** @since v748 */
        public readonly Vec3 $cameraOrientation,
        /** @since v766 */
        public readonly Vec2 $rawMove,
        /** @deprecated v748 */
        public readonly ?Vec3 $vrGazeDirection = null
    ){}
}