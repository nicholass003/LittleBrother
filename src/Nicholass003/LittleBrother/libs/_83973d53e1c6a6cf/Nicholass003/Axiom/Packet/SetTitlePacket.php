<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;

class SetTitlePacket implements Packet{

    public const ID = PacketIds::SET_TITLE;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $type;
    public string $text;
    public int $fadeInTime;
    public int $stayTime;
    public int $fadeOutTime;
    /** @since v448 */
    public string $xboxUserId = '';
    /** @since v448 */
    public string $platformOnlineId = '';
    /** @since v712 */
    public string $filteredTitleText = '';
}