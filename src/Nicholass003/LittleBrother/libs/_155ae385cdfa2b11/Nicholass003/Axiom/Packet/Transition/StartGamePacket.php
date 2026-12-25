<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\GameRule;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class StartGamePacket implements Packet{

    public const ID = PacketIds::START_GAME;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @since v91 */
    public int $actorUniqueId = 0;
    public int $actorRuntimeId;
    /** @since v113 */
    public int $playerGamemode = 0;
    public Vec3 $position;
    /** @since v91 */
    public float $pitch = 0.0;
    /** @since v91 */
    public float $yaw = 0.0;
    public int $seed;
    public int $dimension;
    public int $generator;
    public int $worldGamemode;
    /** @since v91 */
    public int $difficulty = 0;
    public BlockPosition $spawnPosition;
    public bool $hasAchievementsDisabled;
    public int $dayCycleStopTime;
    public bool $eduMode;
    public float $rainLevel;
    public float $lightningLevel;
    /** @since v91 */
    public bool $commandsEnabled = false;
    /** @since v91 */
    public bool $isTexturePacksRequired = false;
    /**
     * @var array<string, GameRule>
     * @since v113
     */
    public array $gameRules = [];
    public string $levelId;
    /** @since v91 */
    public string $worldName = '';
    /** @since v113 */
    public string $premiumWorldTemplateId = '';
    /** @since v113 */
    public bool $isTrial = false;
    /** @since v113 */
    public int $currentTick = 0;
}