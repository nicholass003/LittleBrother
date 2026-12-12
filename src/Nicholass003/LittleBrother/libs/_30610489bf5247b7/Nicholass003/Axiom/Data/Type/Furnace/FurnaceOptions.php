<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Furnace;

final class FurnaceOptions{

    public function __construct(
        public readonly FurnaceLeftTab $leftFurnaceTab,
        public readonly bool $filtering,
        public readonly FurnaceLayout $layout
    ){}
}