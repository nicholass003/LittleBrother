<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Vec2;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\CameraAimAssistActionType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\CameraAimAssistTargetMode;

class CameraAimAssistPacket implements Packet{

    public const ID = PacketIds::CAMERA_AIM_ASSIST;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @since v766 */
    public string $presetId = "";
    public Vec2 $viewAngle;
    public float $distance;
    public CameraAimAssistTargetMode $targetMode;
    public CameraAimAssistActionType $actionType;
    /** @since v827 */
    public bool $showDebugRender = false;
}