<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;

class PhotoTransferPacket implements Packet{

    public const ID = PacketIds::PHOTO_TRANSFER;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $photoName;
    public string $photoData;
    public string $bookId;
    /** @since v465 */
    public int $type = 0;
    /** @since v465 */
    public int $sourceType = 0;
    /** @since v465 */
    public int $ownerActorUniqueId = 0; // Signed long
    /** @since v465 */
    public string $newPhotoName = "";
}