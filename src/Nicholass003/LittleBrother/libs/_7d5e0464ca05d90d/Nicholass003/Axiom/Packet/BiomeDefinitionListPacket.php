<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Biome\BiomeDefinitionData;

class BiomeDefinitionListPacket implements Packet{

    public const ID = PacketIds::BIOME_DEFINITION_LIST;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /**
     * @since v800
     * @var list<BiomeDefinitionData>
     */
    public array $definitionData = [];
    /**
     * @since v800
     * @var list<string>
     */
    public array $strings = [];
    /** @deprecated v800 */
    public string $nbt = "\x0a\x00\x00";
}