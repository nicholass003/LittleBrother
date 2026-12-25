<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Furnace;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\FurnaceLayout;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\FurnaceLeftTab;

final class FurnaceOptions{

    public function __construct(
        public readonly FurnaceLeftTab $leftFurnaceTab,
        public readonly bool $filtering,
        public readonly FurnaceLayout $layout
    ){}
}