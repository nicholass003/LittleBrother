<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\AddBehaviorTreeCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\AddEntityCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\AddHangingEntityCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\AddItemCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\AddItemEntityCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\AddPaintingCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\AddPlayerCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\AdventureSettingsCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\AnimateCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\AvailableCommandsCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\BatchCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\BlockEntityDataCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\BlockEventCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\BlockPickRequestCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\BossEventCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\CameraCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ChangeDimensionCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ChunkRadiusUpdatedCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ClientboundMapItemDataCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ClientToServerHandshakeCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\CommandBlockUpdateCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\CommandStepCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ContainerCloseCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ContainerOpenCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ContainerSetContentCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ContainerSetDataCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ContainerSetSlotCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\CraftingDataCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\CraftingEventCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\DisconnectCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\DropItemCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\EntityEventCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\EntityFallCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\EventCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ExplodeCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\FullChunkDataCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\GameRulesChangedCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\HurtArmorCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\InteractCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\InventoryActionCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ItemFrameDropItemCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\LevelEventCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\LevelSoundEventCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\LoginCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\MapInfoRequestCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\MobArmorEquipmentCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\MobEffectCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\MobEquipmentCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\MoveEntityCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\MovePlayerCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\PlayerActionCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\PlayerInputCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\PlayerListCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\PlaySoundCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\PlayStatusCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\PurchaseReceiptCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\RemoveBlockCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\RemoveEntityCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ReplaceItemInSlotCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\RequestChunkRadiusCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ResourcePackChunkDataCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ResourcePackChunkRequestCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ResourcePackClientResponseCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ResourcePackDataInfoCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ResourcePacksInfoCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ResourcePackStackCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\RespawnCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\RiderJumpCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\Serializer\EntityLinkSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\Serializer\GameRuleSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\Serializer\Map\MapDecorationSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\Serializer\MetadataEntrySerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\Serializer\PlayerListEntrySerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\Serializer\ResourcePack\BehaviorPackInfoEntrySerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\Serializer\ResourcePack\ResourcePackInfoEntrySerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\Serializer\ResourcePack\ResourcePackStackEntrySerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ServerToClientHandshakeCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\SetCommandsEnabledCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\SetDifficultyCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\SetEntityDataCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\SetEntityLinkCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\SetEntityMotionCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\SetHealthCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\SetPlayerGameTypeCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\SetSpawnPositionCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\SetTimeCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\SetTitleCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ShowCreditsCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\ShowStoreOfferCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\SimpleEventCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\SpawnExperienceOrbCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\StartGameCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\StopSoundCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\TakeItemEntityCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\TextCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\TransferCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\UpdateAttributesCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\UpdateBlockCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\UpdateEquipCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\UpdateTradeCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\UseItemCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v313\Serializer\ItemStackSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v340\Serializer\Recipe\FurnaceRecipeSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v340\Serializer\Recipe\ShapedRecipeSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v340\Serializer\Recipe\ShapelessRecipeSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v354\Serializer\Recipe\RecipeIngredientSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v390\Serializer\Recipe\MultiRecipeSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v534\Serializer\UpdateAttributeSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v560\Serializer\Recipe\RecipeWithTypeIdSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v844\Serializer\AttributeSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v844\Serializer\GameRules\BoolGameRuleSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v844\Serializer\GameRules\FloatGameRuleSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v844\Serializer\GameRules\IntGameRuleSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v844\Serializer\Map\MapImageSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Attribute;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\BoolGameRule;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Entity\UpdateAttribute;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\EntityLink;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\FloatGameRule;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\GameRule;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\IntGameRule;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Map\MapDecoration;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Map\MapImage;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Recipe\FurnaceRecipe;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Recipe\MultiRecipe;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Recipe\RecipeIngredient;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Recipe\RecipeWithTypeId;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Recipe\ShapedRecipe;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Recipe\ShapelessRecipe;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ResourcePack\BehaviorPackInfoEntry;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackInfoEntry;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackStackEntry;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Transition\PlayerListEntry;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\AddBehaviorTreePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\AddEntityPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\AddHangingEntityPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\AddItemEntityPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\AddItemPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\AddPaintingPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\AddPlayerPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\AdventureSettingsPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\AnimatePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\AvailableCommandsPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\BatchPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\BlockEntityDataPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\BlockEventPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\BlockPickRequestPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\BossEventPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\CameraPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ChangeDimensionPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ChunkRadiusUpdatedPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ClientboundMapItemDataPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ClientToServerHandshakePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\CommandBlockUpdatePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\CommandStepPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ContainerClosePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ContainerOpenPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ContainerSetContentPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ContainerSetDataPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ContainerSetSlotPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\CraftingDataPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\CraftingEventPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\DisconnectPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\DropItemPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\EntityEventPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\EntityFallPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\EventPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ExplodePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\FullChunkDataPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\GameRulesChangedPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\HurtArmorPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\InteractPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\InventoryActionPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ItemFrameDropItemPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\LevelEventPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\LevelSoundEventPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\LoginPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\MapInfoRequestPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\MobArmorEquipmentPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\MobEffectPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\MobEquipmentPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\MoveEntityPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\MovePlayerPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\PlayerActionPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\PlayerInputPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\PlayerListPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\PlaySoundPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\PlayStatusPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\PurchaseReceiptPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\RemoveBlockPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\RemoveEntityPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ReplaceItemInSlotPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\RequestChunkRadiusPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ResourcePackChunkDataPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ResourcePackChunkRequestPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ResourcePackClientResponsePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ResourcePackDataInfoPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ResourcePacksInfoPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ResourcePackStackPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\RespawnPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\RiderJumpPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ServerToClientHandshakePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\SetCommandsEnabledPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\SetDifficultyPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\SetEntityDataPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\SetEntityLinkPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\SetEntityMotionPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\SetHealthPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\SetPlayerGameTypePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\SetSpawnPositionPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\SetTimePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\SetTitlePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ShowCreditsPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\ShowStoreOfferPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\SimpleEventPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\SpawnExperienceOrbPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\StartGamePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\StopSoundPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\TakeItemEntityPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\TextPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\TransferPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\UpdateAttributesPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\UpdateBlockPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\UpdateEquipPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\UpdateTradePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition\UseItemPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol113 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = new CodecType();
        $codec->register(Attribute::class, new AttributeSerializer());
        $codec->register(BehaviorPackInfoEntry::class, new BehaviorPackInfoEntrySerializer());
        $codec->register(BoolGameRule::class, new BoolGameRuleSerializer());
        $codec->register(EntityLink::class, new EntityLinkSerializer());
        $codec->register(FloatGameRule::class, new FloatGameRuleSerializer());
        $codec->register(FurnaceRecipe::class, new FurnaceRecipeSerializer());
        $codec->register(GameRule::class, new GameRuleSerializer());
        $codec->register(IntGameRule::class, new IntGameRuleSerializer());
        $codec->register(ItemStack::class, new ItemStackSerializer());
        $codec->register(MapDecoration::class, new MapDecorationSerializer());
        $codec->register(MapImage::class, new MapImageSerializer());
        $codec->register(MetadataEntry::class, new MetadataEntrySerializer());
        $codec->register(MultiRecipe::class, new MultiRecipeSerializer());
        $codec->register(PlayerListEntry::class, new PlayerListEntrySerializer());
        $codec->register(RecipeIngredient::class, new RecipeIngredientSerializer());
        $codec->register(RecipeWithTypeId::class, new RecipeWithTypeIdSerializer());
        $codec->register(ResourcePackInfoEntry::class, new ResourcePackInfoEntrySerializer());
        $codec->register(ResourcePackStackEntry::class, new ResourcePackStackEntrySerializer());
        $codec->register(ShapedRecipe::class, new ShapedRecipeSerializer());
        $codec->register(ShapelessRecipe::class, new ShapelessRecipeSerializer());
        $codec->register(UpdateAttribute::class, new UpdateAttributeSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return CodecBuilder::create(ProtocolVersion::v113, $mc?->__toString() ?? "1.1.0", self::buildCodecType())
            ->register(LoginPacket::ID, new LoginCodec())
            ->register(PlayStatusPacket::ID, new PlayStatusCodec())
            ->register(ServerToClientHandshakePacket::ID, new ServerToClientHandshakeCodec())
            ->register(ClientToServerHandshakePacket::ID, new ClientToServerHandshakeCodec())
            ->register(DisconnectPacket::ID, new DisconnectCodec())
            ->register(ResourcePacksInfoPacket::ID, new ResourcePacksInfoCodec())
            ->register(ResourcePackStackPacket::ID, new ResourcePackStackCodec())
            ->register(ResourcePackClientResponsePacket::ID, new ResourcePackClientResponseCodec())
            ->register(TextPacket::ID, new TextCodec())
            ->register(SetTimePacket::ID, new SetTimeCodec())
            ->register(StartGamePacket::ID, new StartGameCodec())
            ->register(AddPlayerPacket::ID, new AddPlayerCodec())
            ->register(AddEntityPacket::ID, new AddEntityCodec())
            ->register(RemoveEntityPacket::ID, new RemoveEntityCodec())
            ->register(AddItemEntityPacket::ID, new AddItemEntityCodec())
            ->register(AddHangingEntityPacket::ID, new AddHangingEntityCodec())
            ->register(TakeItemEntityPacket::ID, new TakeItemEntityCodec())
            ->register(MoveEntityPacket::ID, new MoveEntityCodec())
            ->register(MovePlayerPacket::ID, new MovePlayerCodec())
            ->register(RiderJumpPacket::ID, new RiderJumpCodec())
            ->register(RemoveBlockPacket::ID, new RemoveBlockCodec())
            ->register(UpdateBlockPacket::ID, new UpdateBlockCodec())
            ->register(AddPaintingPacket::ID, new AddPaintingCodec())
            ->register(ExplodePacket::ID, new ExplodeCodec())
            ->register(LevelSoundEventPacket::ID, new LevelSoundEventCodec())
            ->register(LevelEventPacket::ID, new LevelEventCodec())
            ->register(BlockEventPacket::ID, new BlockEventCodec())
            ->register(EntityEventPacket::ID, new EntityEventCodec())
            ->register(MobEffectPacket::ID, new MobEffectCodec())
            ->register(UpdateAttributesPacket::ID, new UpdateAttributesCodec())
            ->register(MobEquipmentPacket::ID, new MobEquipmentCodec())
            ->register(MobArmorEquipmentPacket::ID, new MobArmorEquipmentCodec())
            ->register(InteractPacket::ID, new InteractCodec())
            ->register(BlockPickRequestPacket::ID, new BlockPickRequestCodec())
            ->register(UseItemPacket::ID, new UseItemCodec())
            ->register(PlayerActionPacket::ID, new PlayerActionCodec())
            ->register(EntityFallPacket::ID, new EntityFallCodec())
            ->register(HurtArmorPacket::ID, new HurtArmorCodec())
            ->register(SetEntityDataPacket::ID, new SetEntityDataCodec())
            ->register(SetEntityMotionPacket::ID, new SetEntityMotionCodec())
            ->register(SetEntityLinkPacket::ID, new SetEntityLinkCodec())
            ->register(SetHealthPacket::ID, new SetHealthCodec())
            ->register(SetSpawnPositionPacket::ID, new SetSpawnPositionCodec())
            ->register(AnimatePacket::ID, new AnimateCodec())
            ->register(RespawnPacket::ID, new RespawnCodec())
            ->register(DropItemPacket::ID, new DropItemCodec())
            ->register(InventoryActionPacket::ID, new InventoryActionCodec())
            ->register(ContainerOpenPacket::ID, new ContainerOpenCodec())
            ->register(ContainerClosePacket::ID, new ContainerCloseCodec())
            ->register(ContainerSetSlotPacket::ID, new ContainerSetSlotCodec())
            ->register(ContainerSetDataPacket::ID, new ContainerSetDataCodec())
            ->register(ContainerSetContentPacket::ID, new ContainerSetContentCodec())
            ->register(CraftingDataPacket::ID, new CraftingDataCodec())
            ->register(CraftingEventPacket::ID, new CraftingEventCodec())
            ->register(AdventureSettingsPacket::ID, new AdventureSettingsCodec())
            ->register(BlockEntityDataPacket::ID, new BlockEntityDataCodec())
            ->register(PlayerInputPacket::ID, new PlayerInputCodec())
            ->register(FullChunkDataPacket::ID, new FullChunkDataCodec())
            ->register(SetCommandsEnabledPacket::ID, new SetCommandsEnabledCodec())
            ->register(SetDifficultyPacket::ID, new SetDifficultyCodec())
            ->register(ChangeDimensionPacket::ID, new ChangeDimensionCodec())
            ->register(SetPlayerGameTypePacket::ID, new SetPlayerGameTypeCodec())
            ->register(PlayerListPacket::ID, new PlayerListCodec())
            ->register(SimpleEventPacket::ID, new SimpleEventCodec())
            ->register(EventPacket::ID, new EventCodec())
            ->register(SpawnExperienceOrbPacket::ID, new SpawnExperienceOrbCodec())
            ->register(ClientboundMapItemDataPacket::ID, new ClientboundMapItemDataCodec())
            ->register(MapInfoRequestPacket::ID, new MapInfoRequestCodec())
            ->register(RequestChunkRadiusPacket::ID, new RequestChunkRadiusCodec())
            ->register(ChunkRadiusUpdatedPacket::ID, new ChunkRadiusUpdatedCodec())
            ->register(ItemFrameDropItemPacket::ID, new ItemFrameDropItemCodec())
            ->register(ReplaceItemInSlotPacket::ID, new ReplaceItemInSlotCodec())
            ->register(GameRulesChangedPacket::ID, new GameRulesChangedCodec())
            ->register(CameraPacket::ID, new CameraCodec())
            ->register(AddItemPacket::ID, new AddItemCodec())
            ->register(BossEventPacket::ID, new BossEventCodec())
            ->register(ShowCreditsPacket::ID, new ShowCreditsCodec())
            ->register(AvailableCommandsPacket::ID, new AvailableCommandsCodec())
            ->register(CommandStepPacket::ID, new CommandStepCodec())
            ->register(CommandBlockUpdatePacket::ID, new CommandBlockUpdateCodec())
            ->register(UpdateTradePacket::ID, new UpdateTradeCodec())
            ->register(UpdateEquipPacket::ID, new UpdateEquipCodec())
            ->register(ResourcePackDataInfoPacket::ID, new ResourcePackDataInfoCodec())
            ->register(ResourcePackChunkDataPacket::ID, new ResourcePackChunkDataCodec())
            ->register(ResourcePackChunkRequestPacket::ID, new ResourcePackChunkRequestCodec())
            ->register(TransferPacket::ID, new TransferCodec())
            ->register(PlaySoundPacket::ID, new PlaySoundCodec())
            ->register(StopSoundPacket::ID, new StopSoundCodec())
            ->register(SetTitlePacket::ID, new SetTitleCodec())
            ->register(AddBehaviorTreePacket::ID, new AddBehaviorTreeCodec())
            ->register(ShowStoreOfferPacket::ID, new ShowStoreOfferCodec())
            ->register(PurchaseReceiptPacket::ID, new PurchaseReceiptCodec())
            ->register(BatchPacket::ID, new BatchCodec());
    }
}