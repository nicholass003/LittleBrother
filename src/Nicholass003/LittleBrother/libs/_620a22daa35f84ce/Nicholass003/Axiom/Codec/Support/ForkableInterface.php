<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_620a22daa35f84ce\Nicholass003\Axiom\Codec\Support;

interface ForkableInterface{

    public function fork() : static;
}