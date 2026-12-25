<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Camera;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Vec2;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\ControlScheme;

class CameraPreset{

    public const AUDIO_LISTENER_TYPE_CAMERA = 0;
    public const AUDIO_LISTENER_TYPE_PLAYER = 1;

    /** @since v2193 */
    public readonly bool $applyInheritedStartingRotation;
    /** @since v2193 */
    public readonly ?Vec2 $startingRotation;

    public function __construct(
        public readonly string $name,
        public readonly string $parent,
        public readonly ?float $xPosition,
        public readonly ?float $yPosition,
        public readonly ?float $zPosition,
        public readonly ?float $pitch,
        public readonly ?float $yaw,
        /** @since v729 */
        public readonly ?float $rotationSpeed,
        /** @since v729 */
        public readonly ?bool $snapToTarget,
        /** @since v748 */
        public readonly ?Vec2 $horizontalRotationLimit,
        /** @since v748 */
        public readonly ?Vec2 $verticalRotationLimit,
        /** @since v748 */
        public readonly ?bool $continueTargeting,
        /** @since v766 */
        public readonly ?float $blockListeningRadius,
        /** @since v712 */
        public readonly ?Vec2 $viewOffset,
        /** @since v729 */
        public readonly ?Vec3 $entityOffset,
        /** @since v712 */
        public readonly ?float $radius,
        /** @since v776 */
        public readonly ?float $yawLimitMin,
        /** @since v776 */
        public readonly ?float $yawLimitMax,
        public readonly ?int $audioListenerType,
        public readonly ?bool $playerEffects,
        /** @since v766 */
        public readonly ?CameraPresetAimAssist $aimAssist,
        /** @since v800 */
        public readonly ?ControlScheme $controlScheme,
        bool $applyInheritedStartingRotation = false,
        ?Vec2 $startingRotation = null,
        /**
         * @since v748
         * @deprecated v818
         */
        public readonly ?bool $alignTargetAndCameraForward = null
    ){
        $this->applyInheritedStartingRotation = $applyInheritedStartingRotation;
        $this->startingRotation = $startingRotation;
    }
}