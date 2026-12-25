<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v898\Serializer\Telemetry;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryAchievement;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryActorDefinition;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryBellUsed;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryBossKilled;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryCauldronUsed;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryCodeBuilderRuntimeAction;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryCodeBuilderScoreboard;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryComposterUsed;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryCopperWaxedOrUnwaxed;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryData;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryEmpty;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryInteraction;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryItemUsed;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryMobBorn;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryMobKilled;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryPiglinBarter;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryPlayerDied;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryPoiCauldronUsed;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryPortalCreated;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryPortalUsed;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryRaidUpdate;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetrySlashCommand;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryTargetBlockHit;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class LegacyTelemetryDataSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : LegacyTelemetryData{
		return match(LegacyTelemetryDataType::fromPacket(VarInt::readUnsignedInt($in))){
			LegacyTelemetryDataType::ACHIEVEMENT => new LegacyTelemetryAchievement(
				achievementId: Byte::readUnsigned($in)
			),
			LegacyTelemetryDataType::INTERACTION => new LegacyTelemetryInteraction(
				interactedActorId: VarInt::readSignedLong($in),
				interactionType: Byte::readUnsigned($in),
				actorType: VarInt::readSignedInt($in),
				actorVariant: VarInt::readSignedInt($in),
				actorColor: Byte::readUnsigned($in)
			),
			LegacyTelemetryDataType::PORTAL_CREATED => new LegacyTelemetryPortalCreated(
				dimensionId: VarInt::readSignedInt($in)
			),
			LegacyTelemetryDataType::PORTAL_USED => new LegacyTelemetryPortalUsed(
				sourceDimensionId: VarInt::readSignedInt($in),
				targetDimensionId: VarInt::readSignedInt($in)
			),
			LegacyTelemetryDataType::MOB_KILLED => new LegacyTelemetryMobKilled(
				instigatorActorId: VarInt::readSignedLong($in),
				targetActorId: VarInt::readSignedLong($in),
				instigatorChildActorType: VarInt::readSignedInt($in),
				damageSource: VarInt::readSignedInt($in),
				tradeTier: VarInt::readSignedInt($in),
				traderName: CodecHelper::readString($in)
			),
			LegacyTelemetryDataType::CAULDRON_USED => new LegacyTelemetryCauldronUsed(
				contentsColor: VarInt::readUnsignedInt($in),
				contentsType: LE::readSignedShort($in),
				fillLevel: LE::readSignedShort($in)
			),
			LegacyTelemetryDataType::PLAYER_DIED => new LegacyTelemetryPlayerDied(
				instigatorActorId: VarInt::readSignedInt($in),
				instigatorMobVariant: VarInt::readSignedInt($in),
				damageSource: VarInt::readSignedInt($in),
				diedInRaid: CodecHelper::readBool($in)
			),
			LegacyTelemetryDataType::BOSS_KILLED => new LegacyTelemetryBossKilled(
				bossActorId: VarInt::readSignedLong($in),
				partySize: VarInt::readSignedInt($in),
				bossType: VarInt::readSignedInt($in)
			),
			LegacyTelemetryDataType::SLASH_COMMAND => new LegacyTelemetrySlashCommand(
				successCount: VarInt::readSignedInt($in),
				errorCount: VarInt::readSignedInt($in),
				commandName: CodecHelper::readString($in),
				errorList: CodecHelper::readString($in)
			),
			LegacyTelemetryDataType::MOB_BORN => new LegacyTelemetryMobBorn(
				actorType: VarInt::readSignedInt($in),
				actorVariant: VarInt::readSignedInt($in),
				color: Byte::readUnsigned($in)
			),
			LegacyTelemetryDataType::POI_CAULDRON_USED => new LegacyTelemetryPoiCauldronUsed(
				interactionType: Byte::readUnsigned($in),
				itemId: LE::readSignedShort($in)
			),
			LegacyTelemetryDataType::COMPOSTER_USED => new LegacyTelemetryComposterUsed(
				interactionType: Byte::readUnsigned($in),
				itemId: LE::readSignedShort($in)
			),
			LegacyTelemetryDataType::BELL_USED => new LegacyTelemetryBellUsed(
				itemId: LE::readSignedShort($in)
			),
			LegacyTelemetryDataType::ACTOR_DEFINITION => new LegacyTelemetryActorDefinition(
				eventName: CodecHelper::readString($in)
			),
			LegacyTelemetryDataType::RAID_UPDATE => new LegacyTelemetryRaidUpdate(
				currentWave: VarInt::readSignedInt($in),
				totalWaves: VarInt::readSignedInt($in),
				success: CodecHelper::readBool($in)
			),
			LegacyTelemetryDataType::TARGET_BLOCK_HIT => new LegacyTelemetryTargetBlockHit(
				redstoneLevel: VarInt::readSignedInt($in)
			),
			LegacyTelemetryDataType::PIGLIN_BARTER => new LegacyTelemetryPiglinBarter(
				itemId: VarInt::readSignedInt($in),
				wasTargetingBarteringPlayer: CodecHelper::readBool($in)
			),
			LegacyTelemetryDataType::COPPER_WAXED_OR_UNWAXED => new LegacyTelemetryCopperWaxedOrUnwaxed(
				blockId: VarInt::readSignedInt($in)
			),
			LegacyTelemetryDataType::CODE_BUILDER_RUNTIME_ACTION => new LegacyTelemetryCodeBuilderRuntimeAction(
				action: CodecHelper::readString($in)
			),
			LegacyTelemetryDataType::CODE_BUILDER_SCOREBOARD => new LegacyTelemetryCodeBuilderScoreboard(
				objectiveName: CodecHelper::readString($in),
				score: VarInt::readSignedInt($in)
			),
			LegacyTelemetryDataType::ITEM_USED => new LegacyTelemetryItemUsed(
				itemId: LE::readSignedShort($in),
				itemAux: LE::readSignedInt($in),
				useMethod: LE::readSignedInt($in),
				count: LE::readSignedInt($in)
			),
			LegacyTelemetryDataType::EMPTY => new LegacyTelemetryEmpty(),
		};
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof LegacyTelemetryData);
		VarInt::writeUnsignedInt($out, $data->type->toPacket());
		if($data instanceof LegacyTelemetryAchievement){
			Byte::writeUnsigned($out, $data->achievementId);
		}elseif($data instanceof LegacyTelemetryInteraction){
			VarInt::writeSignedLong($out, $data->interactedActorId);
			Byte::writeUnsigned($out, $data->interactionType);
			VarInt::writeSignedInt($out, $data->actorType);
			VarInt::writeSignedInt($out, $data->actorVariant);
			Byte::writeUnsigned($out, $data->actorColor);
		}elseif($data instanceof LegacyTelemetryPortalCreated){
			VarInt::writeSignedInt($out, $data->dimensionId);
		}elseif($data instanceof LegacyTelemetryPortalUsed){
			VarInt::writeSignedInt($out, $data->sourceDimensionId);
			VarInt::writeSignedInt($out, $data->targetDimensionId);
		}elseif($data instanceof LegacyTelemetryMobKilled){
			VarInt::writeSignedLong($out, $data->instigatorActorId);
			VarInt::writeSignedLong($out, $data->targetActorId);
			VarInt::writeSignedInt($out, $data->instigatorChildActorType);
			VarInt::writeSignedInt($out, $data->damageSource);
			VarInt::writeSignedInt($out, $data->tradeTier);
			CodecHelper::writeString($out, $data->traderName);
		}elseif($data instanceof LegacyTelemetryCauldronUsed){
			VarInt::writeUnsignedInt($out, $data->contentsColor);
			LE::writeSignedShort($out, $data->contentsType);
			LE::writeSignedShort($out, $data->fillLevel);
		}elseif($data instanceof LegacyTelemetryPlayerDied){
			VarInt::writeSignedInt($out, $data->instigatorActorId);
			VarInt::writeSignedInt($out, $data->instigatorMobVariant);
			VarInt::writeSignedInt($out, $data->damageSource);
			CodecHelper::writeBool($out, $data->diedInRaid);
		}elseif($data instanceof LegacyTelemetryBossKilled){
			VarInt::writeSignedLong($out, $data->bossActorId);
			VarInt::writeSignedInt($out, $data->partySize);
			VarInt::writeSignedInt($out, $data->bossType);
		}elseif($data instanceof LegacyTelemetrySlashCommand){
			VarInt::writeSignedInt($out, $data->successCount);
			VarInt::writeSignedInt($out, $data->errorCount);
			CodecHelper::writeString($out, $data->commandName);
			CodecHelper::writeString($out, $data->errorList);
		}elseif($data instanceof LegacyTelemetryMobBorn){
			VarInt::writeSignedInt($out, $data->actorType);
			VarInt::writeSignedInt($out, $data->actorVariant);
			Byte::writeUnsigned($out, $data->color);
		}elseif($data instanceof LegacyTelemetryPoiCauldronUsed){
			Byte::writeUnsigned($out, $data->interactionType);
			LE::writeSignedShort($out, $data->itemId);
		}elseif($data instanceof LegacyTelemetryComposterUsed){
			Byte::writeUnsigned($out, $data->interactionType);
			LE::writeSignedShort($out, $data->itemId);
		}elseif($data instanceof LegacyTelemetryBellUsed){
			LE::writeSignedShort($out, $data->itemId);
		}elseif($data instanceof LegacyTelemetryActorDefinition){
			CodecHelper::writeString($out, $data->eventName);
		}elseif($data instanceof LegacyTelemetryRaidUpdate){
			VarInt::writeSignedInt($out, $data->currentWave);
			VarInt::writeSignedInt($out, $data->totalWaves);
			CodecHelper::writeBool($out, $data->success);
		}elseif($data instanceof LegacyTelemetryTargetBlockHit){
			VarInt::writeSignedInt($out, $data->redstoneLevel);
		}elseif($data instanceof LegacyTelemetryPiglinBarter){
			VarInt::writeSignedInt($out, $data->itemId);
			CodecHelper::writeBool($out, $data->wasTargetingBarteringPlayer);
		}elseif($data instanceof LegacyTelemetryCopperWaxedOrUnwaxed){
			VarInt::writeSignedInt($out, $data->blockId);
		}elseif($data instanceof LegacyTelemetryCodeBuilderRuntimeAction){
			CodecHelper::writeString($out, $data->action);
		}elseif($data instanceof LegacyTelemetryCodeBuilderScoreboard){
			CodecHelper::writeString($out, $data->objectiveName);
			VarInt::writeSignedInt($out, $data->score);
		}elseif($data instanceof LegacyTelemetryItemUsed){
			LE::writeSignedShort($out, $data->itemId);
			LE::writeSignedInt($out, $data->itemAux);
			LE::writeSignedInt($out, $data->useMethod);
			LE::writeSignedInt($out, $data->count);
		}
	}
}