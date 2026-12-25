<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;

class NetworkSettingsPacket implements Packet{

    public const ID = PacketIds::NETWORK_SETTINGS;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $compressionThreshold;
    /** @since v554 */
    public int $compressionAlgorithm = 0;
    /** @since v554 */
    public bool $enableClientThrottling = false;
    /** @since v554 */
    public int $clientThrottleThreshold = 0;
    /** @since v554 */
    public float $clientThrottleScalar = 0.0;
    /** @since v2259 */
    public int $recoveryProfile = 0;
}