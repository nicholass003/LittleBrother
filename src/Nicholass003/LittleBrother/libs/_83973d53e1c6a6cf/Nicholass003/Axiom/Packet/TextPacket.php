<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\TextType;

class TextPacket implements Packet{

    public const ID = PacketIds::TEXT;
    public const RECIPIENT = PacketRecipient::BOTH;

    public TextType $type;
    public bool $needsTranslation = false;
    public string $sourceName = "";
    public string $message = "";
    /** @var string[] */
    public array $parameters = [];
    /** @since v2259 */
    public bool $queue = false;
    public string $xboxUserId = "";
    /** @since v223 */
    public string $platformChatId = "";
    /** @since v685 */
    public ?string $filteredMessage = null;
    /**
     * @since v223
     * @deprecated v291
     */
    public string $sourceThirdPartyName = "";
    /**
     * @since v223
     * @deprecated v291
     */
    public int $sourcePlatformId = 0;
}