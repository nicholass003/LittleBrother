<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum CommandOutputType : string{
    use OrdinalEnumTrait;

    case NONE = "none";
    case LAST = "lastoutput";
    case SILENT = "silent";
    case ALL = "alloutput";
    case DATA_SET = "dataset";
}