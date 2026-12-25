<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum BookEditType : int{
    use PacketIntEnumTrait;

    case REPLACE_PAGE = 0;
    case ADD_PAGE = 1;
    case DELETE_PAGE = 2;
    case SWAP_PAGES = 3;
    case SIGN_BOOK = 4;
}