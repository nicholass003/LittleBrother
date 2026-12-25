<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Camera;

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