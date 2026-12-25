<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type;

class GatheringJoinInfo{

    /** @since v975 */
    public readonly ?string $targetId;
    /** @since v975 */
    public readonly ?string $scenarioId;
    /** @since v975 */
    public readonly ?string $serverId;
    /** @since v924 */
    public readonly string $storeId;

    public function __construct(
        public readonly string $experienceId,
        public readonly string $experienceName,
        public readonly ?string $experienceWorldId,
        public readonly ?string $experienceWorldName,
        public readonly string $creatorId,
        ?string $targetId = null,
        ?string $scenarioId = null,
        ?string $serverId = null,
        string $storeId = ''
    ){
        $this->targetId = $targetId;
        $this->scenarioId = $scenarioId;
        $this->serverId = $serverId;
        $this->storeId = $storeId;
    }
}