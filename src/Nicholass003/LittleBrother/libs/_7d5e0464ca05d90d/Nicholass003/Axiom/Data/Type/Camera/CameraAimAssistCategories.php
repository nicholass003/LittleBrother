<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Camera;

/** @deprecated v776 */
class CameraAimAssistCategories{

    /**
     * @param list<CameraAimAssistCategory> $categories
     */
    public function __construct(
        public readonly string $identifier,
        public readonly array $categories
    ){}
}