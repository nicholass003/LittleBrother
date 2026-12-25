<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Camera\CameraFadeInstruction;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Camera\CameraFovInstruction;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Camera\CameraSetInstruction;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Camera\CameraSplineInstruction;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Camera\CameraTargetInstruction;

class CameraInstructionPacket implements Packet{

    public const ID = PacketIds::CAMERA_INSTRUCTION;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @since v618 */
    public ?CameraSetInstruction $set = null;
    /** @since v618 */
    public ?bool $clear = null;
    /** @since v618 */
    public ?CameraFadeInstruction $fade = null;
    /** @since v712 */
    public ?CameraTargetInstruction $target = null;
    /** @since v712 */
    public ?bool $removeTarget = null;
    /** @since v827 */
    public ?CameraFovInstruction $fieldOfView = null;
    public ?CameraSplineInstruction $spline = null;
    public ?int $attachToEntity = null;
    public ?bool $detachFromEntity = null;
    /** @deprecated v618 */
    public string $nbt = "\x0a\x00\x00";
}