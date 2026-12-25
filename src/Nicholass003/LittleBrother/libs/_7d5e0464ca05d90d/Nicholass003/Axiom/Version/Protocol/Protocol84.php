<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\AddEntityCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\AddItemEntityCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\AddPaintingCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\AddPlayerCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\AdventureSettingsCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\AnimateCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\BatchCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\BlockEntityDataCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\BlockEventCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\ChangeDimensionCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\ChunkRadiusUpdatedCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\ClientboundMapItemDataCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\ContainerOpenCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\ContainerSetContentCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\ContainerSetDataCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\ContainerSetSlotCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\CraftingDataCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\CraftingEventCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\DisconnectCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\EntityEventCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\ExplodeCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\FullChunkDataCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\HurtArmorCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\InteractCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\ItemFrameDropItemCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\LevelEventCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\LoginCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\MapInfoRequestCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\MobArmorEquipmentCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\MobEffectCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\MobEquipmentCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\MoveEntityCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\MovePlayerCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\PlayerActionCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\PlayerInputCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\PlayerListCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\RemoveBlockCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\RemoveEntityCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\RequestChunkRadiusCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\RespawnCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\RiderJumpCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer\AttributeSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer\BlockPositionSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer\EntityLinkSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer\ItemStackSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer\Map\MapDecorationSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer\Map\MapImageSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer\MetadataEntrySerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer\PlayerListEntrySerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer\Recipe\FurnaceRecipeSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer\Recipe\RecipeWithTypeIdSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer\Recipe\ShapedRecipeSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer\Recipe\ShapelessRecipeSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer\UpdateAttributeSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\Serializer\Vec3Serializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\ServerToClientHandshakeCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\SetDifficultyCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\SetEntityDataCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\SetEntityMotionCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\SetHealthCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\SetPlayerGameTypeCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\SetSpawnPositionCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\SetTimeCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\SpawnExperienceOrbCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\StartGameCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\TakeItemEntityCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\TelemetryEventCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\TextCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\UpdateAttributesCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\UpdateBlockCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v84\UseItemCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Attribute;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Entity\UpdateAttribute;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\EntityLink;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Map\MapDecoration;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Map\MapImage;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\FurnaceRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\RecipeWithTypeId;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\ShapedRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\ShapelessRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Transition\PlayerListEntry;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\AddEntityPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\AddHangingEntityPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\AddItemEntityPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\AddPaintingPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\AddPlayerPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\AdventureSettingsPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\AnimatePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\AvailableCommandsPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\BatchPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\BlockEntityDataPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\BlockEventPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\BossEventPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\CameraPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ChangeDimensionPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ChunkRadiusUpdatedPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ClientboundMapItemDataPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\CommandStepPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ContainerOpenPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ContainerSetContentPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ContainerSetDataPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ContainerSetSlotPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\CraftingDataPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\CraftingEventPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\DisconnectPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\EntityEventPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\EventPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ExplodePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\FullChunkDataPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\GameRulesChangedPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\HurtArmorPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\InteractPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\InventoryActionPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ItemFrameDropItemPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\LevelEventPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\LevelSoundEventPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\LoginPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\MapInfoRequestPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\MobArmorEquipmentPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\MobEffectPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\MobEquipmentPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\MoveEntityPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\MovePlayerPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\PacketIds;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\PlayerActionPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\PlayerInputPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\PlayerListPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\RemoveBlockPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\RemoveEntityPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\RequestChunkRadiusPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ResourcePackChunkDataPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ResourcePackChunkRequestPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ResourcePackClientResponsePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ResourcePackDataInfoPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ResourcePacksInfoPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ResourcePackStackPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\RespawnPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\RiderJumpPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\ServerToClientHandshakePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\SetCommandsEnabledPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\SetDifficultyPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\SetEntityDataPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\SetEntityMotionPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\SetHealthPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\SetPlayerGameTypePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\SetSpawnPositionPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\SetTimePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\SpawnExperienceOrbPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\StartGamePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\TakeItemEntityPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\TelemetryEventPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\TextPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\UpdateAttributesPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\UpdateBlockPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\UseItemPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol84 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol91::buildCodecType()->fork();
        $codec->override(Attribute::class, new AttributeSerializer());
        $codec->register(BlockPosition::class, new BlockPositionSerializer());
        $codec->override(EntityLink::class, new EntityLinkSerializer());
        $codec->override(FurnaceRecipe::class, new FurnaceRecipeSerializer());
        $codec->override(ItemStack::class, new ItemStackSerializer());
        $codec->override(MapDecoration::class, new MapDecorationSerializer());
        $codec->override(MapImage::class, new MapImageSerializer());
        $codec->override(MetadataEntry::class, new MetadataEntrySerializer());
        $codec->override(PlayerListEntry::class, new PlayerListEntrySerializer());
        $codec->override(RecipeWithTypeId::class, new RecipeWithTypeIdSerializer());
        $codec->override(ShapedRecipe::class, new ShapedRecipeSerializer());
        $codec->override(ShapelessRecipe::class, new ShapelessRecipeSerializer());
        $codec->override(UpdateAttribute::class, new UpdateAttributeSerializer());
        $codec->register(Vec3::class, new Vec3Serializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol91::build()->fork(ProtocolVersion::v84, $mc?->__toString() ?? "0.15.10")
            ->remove(ResourcePacksInfoPacket::ID)
            ->remove(ResourcePackStackPacket::ID)
            ->remove(ResourcePackClientResponsePacket::ID)
            ->remove(AddHangingEntityPacket::ID)
            ->remove(LevelSoundEventPacket::ID)
            ->remove(InventoryActionPacket::ID)
            ->remove(SetCommandsEnabledPacket::ID)
            ->remove(EventPacket::ID)
            ->remove(GameRulesChangedPacket::ID)
            ->remove(CameraPacket::ID)
            ->remove(BossEventPacket::ID)
            ->remove(AvailableCommandsPacket::ID)
            ->remove(CommandStepPacket::ID)
            ->remove(ResourcePackDataInfoPacket::ID)
            ->remove(ResourcePackChunkDataPacket::ID)
            ->remove(ResourcePackChunkRequestPacket::ID)
            ->override(LoginPacket::ID, new LoginCodec())
            ->override(ServerToClientHandshakePacket::ID, new ServerToClientHandshakeCodec())
            ->override(DisconnectPacket::ID, new DisconnectCodec())
            ->override(TextPacket::ID, new TextCodec())
            ->override(SetTimePacket::ID, new SetTimeCodec())
            ->override(StartGamePacket::ID, new StartGameCodec())
            ->override(AddPlayerPacket::ID, new AddPlayerCodec())
            ->override(AddEntityPacket::ID, new AddEntityCodec())
            ->override(RemoveEntityPacket::ID, new RemoveEntityCodec())
            ->override(AddItemEntityPacket::ID, new AddItemEntityCodec())
            ->override(TakeItemEntityPacket::ID, new TakeItemEntityCodec())
            ->override(MoveEntityPacket::ID, new MoveEntityCodec())
            ->override(MovePlayerPacket::ID, new MovePlayerCodec())
            ->override(RiderJumpPacket::ID, new RiderJumpCodec())
            ->override(RemoveBlockPacket::ID, new RemoveBlockCodec())
            ->override(UpdateBlockPacket::ID, new UpdateBlockCodec())
            ->override(AddPaintingPacket::ID, new AddPaintingCodec())
            ->override(ExplodePacket::ID, new ExplodeCodec())
            ->override(LevelEventPacket::ID, new LevelEventCodec())
            ->override(BlockEventPacket::ID, new BlockEventCodec())
            ->override(EntityEventPacket::ID, new EntityEventCodec())
            ->override(MobEffectPacket::ID, new MobEffectCodec())
            ->override(UpdateAttributesPacket::ID, new UpdateAttributesCodec())
            ->override(MobEquipmentPacket::ID, new MobEquipmentCodec())
            ->override(MobArmorEquipmentPacket::ID, new MobArmorEquipmentCodec())
            ->override(InteractPacket::ID, new InteractCodec())
            ->override(UseItemPacket::ID, new UseItemCodec())
            ->override(PlayerActionPacket::ID, new PlayerActionCodec())
            ->override(HurtArmorPacket::ID, new HurtArmorCodec())
            ->override(SetEntityDataPacket::ID, new SetEntityDataCodec())
            ->override(SetEntityMotionPacket::ID, new SetEntityMotionCodec())
            ->override(SetHealthPacket::ID, new SetHealthCodec())
            ->override(SetSpawnPositionPacket::ID, new SetSpawnPositionCodec())
            ->override(AnimatePacket::ID, new AnimateCodec())
            ->override(RespawnPacket::ID, new RespawnCodec())
            ->override(ContainerOpenPacket::ID, new ContainerOpenCodec())
            ->override(ContainerSetSlotPacket::ID, new ContainerSetSlotCodec())
            ->override(ContainerSetDataPacket::ID, new ContainerSetDataCodec())
            ->override(ContainerSetContentPacket::ID, new ContainerSetContentCodec())
            ->override(CraftingDataPacket::ID, new CraftingDataCodec())
            ->override(CraftingEventPacket::ID, new CraftingEventCodec())
            ->override(AdventureSettingsPacket::ID, new AdventureSettingsCodec())
            ->override(BlockEntityDataPacket::ID, new BlockEntityDataCodec())
            ->override(PlayerInputPacket::ID, new PlayerInputCodec())
            ->override(FullChunkDataPacket::ID, new FullChunkDataCodec())
            ->override(SetDifficultyPacket::ID, new SetDifficultyCodec())
            ->override(ChangeDimensionPacket::ID, new ChangeDimensionCodec())
            ->override(SetPlayerGameTypePacket::ID, new SetPlayerGameTypeCodec())
            ->override(PlayerListPacket::ID, new PlayerListCodec())
            ->override(SpawnExperienceOrbPacket::ID, new SpawnExperienceOrbCodec())
            ->override(ClientboundMapItemDataPacket::ID, new ClientboundMapItemDataCodec())
            ->override(MapInfoRequestPacket::ID, new MapInfoRequestCodec())
            ->override(RequestChunkRadiusPacket::ID, new RequestChunkRadiusCodec())
            ->override(ChunkRadiusUpdatedPacket::ID, new ChunkRadiusUpdatedCodec())
            ->override(ItemFrameDropItemPacket::ID, new ItemFrameDropItemCodec())
            ->register(TelemetryEventPacket::ID, new TelemetryEventCodec())
            ->override(BatchPacket::ID, new BatchCodec())
            ->overrideCodecType(self::buildCodecType())
            ->remap(PacketIds::TEXT, 7)
            ->remap(PacketIds::SET_TIME, 8)
            ->remap(PacketIds::START_GAME, 9)
            ->remap(PacketIds::ADD_PLAYER, 10)
            ->remap(PacketIds::ADD_ENTITY, 11)
            ->remap(PacketIds::REMOVE_ENTITY, 12)
            ->remap(PacketIds::ADD_ITEM_ENTITY, 13)
            ->remap(PacketIds::TAKE_ITEM_ENTITY, 14)
            ->remap(PacketIds::MOVE_ENTITY, 15)
            ->remap(PacketIds::MOVE_PLAYER, 16)
            ->remap(PacketIds::RIDER_JUMP, 17)
            ->remap(PacketIds::REMOVE_BLOCK, 18)
            ->remap(PacketIds::UPDATE_BLOCK, 19)
            ->remap(PacketIds::ADD_PAINTING, 20)
            ->remap(PacketIds::EXPLODE, 21)
            ->remap(PacketIds::LEVEL_EVENT, 22)
            ->remap(PacketIds::BLOCK_EVENT, 23)
            ->remap(PacketIds::ENTITY_EVENT, 24)
            ->remap(PacketIds::MOB_EFFECT, 25)
            ->remap(PacketIds::UPDATE_ATTRIBUTES, 26)
            ->remap(PacketIds::MOB_EQUIPMENT, 27)
            ->remap(PacketIds::MOB_ARMOR_EQUIPMENT, 28)
            ->remap(PacketIds::INTERACT, 30)
            ->remap(PacketIds::USE_ITEM, 31)
            ->remap(PacketIds::PLAYER_ACTION, 32)
            ->remap(PacketIds::HURT_ARMOR, 33)
            ->remap(PacketIds::SET_ENTITY_DATA, 34)
            ->remap(PacketIds::SET_ENTITY_MOTION, 35)
            ->remap(PacketIds::SET_ENTITY_LINK, 36)
            ->remap(PacketIds::SET_HEALTH, 37)
            ->remap(PacketIds::SET_SPAWN_POSITION, 38)
            ->remap(PacketIds::ANIMATE, 39)
            ->remap(PacketIds::RESPAWN, 40)
            ->remap(PacketIds::DROP_ITEM, 41)
            ->remap(PacketIds::CONTAINER_OPEN, 42)
            ->remap(PacketIds::CONTAINER_CLOSE, 43)
            ->remap(PacketIds::CONTAINER_SET_SLOT, 44)
            ->remap(PacketIds::CONTAINER_SET_DATA, 45)
            ->remap(PacketIds::CONTAINER_SET_CONTENT, 46)
            ->remap(PacketIds::CRAFTING_DATA, 47)
            ->remap(PacketIds::CRAFTING_EVENT, 48)
            ->remap(PacketIds::ADVENTURE_SETTINGS, 49)
            ->remap(PacketIds::BLOCK_ENTITY_DATA, 50)
            ->remap(PacketIds::PLAYER_INPUT, 51)
            ->remap(PacketIds::FULL_CHUNK_DATA, 52)
            ->remap(PacketIds::SET_DIFFICULTY, 53)
            ->remap(PacketIds::CHANGE_DIMENSION, 54)
            ->remap(PacketIds::SET_PLAYER_GAME_TYPE, 55)
            ->remap(PacketIds::PLAYER_LIST, 56)
            ->remap(PacketIds::SPAWN_EXPERIENCE_ORB, 58)
            ->remap(PacketIds::CLIENTBOUND_MAP_ITEM_DATA, 59)
            ->remap(PacketIds::MAP_INFO_REQUEST, 60)
            ->remap(PacketIds::REQUEST_CHUNK_RADIUS, 61)
            ->remap(PacketIds::CHUNK_RADIUS_UPDATED, 62)
            ->remap(PacketIds::ITEM_FRAME_DROP_ITEM, 63)
            ->remap(PacketIds::ADD_ITEM, 65)
            ->remap(PacketIds::REPLACE_SELECTED_ITEM, 64)
            ->remap(PacketIds::TELEMETRY_EVENT, 57);
    }
}