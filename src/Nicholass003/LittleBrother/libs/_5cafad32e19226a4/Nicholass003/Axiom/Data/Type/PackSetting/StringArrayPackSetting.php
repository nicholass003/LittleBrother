<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\PackSetting;

final class StringArrayPackSetting extends PackSetting{

    /** @var list<string> */
    public array $value;

    /**
     * @param string[] $value
     * @phpstan-param list<string> $value
     */
    public function __construct(string $name, array $value){
        parent::__construct($name);
        $this->value = $value;
    }
}