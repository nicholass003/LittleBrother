<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v503;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryAchievement;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryActorDefinition;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryAgentCommand;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryBellUsed;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryBossKilled;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryCauldronUsed;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryCodeBuilderRuntimeAction;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryCodeBuilderScoreboard;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryComposterUsed;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryCopperWaxedOrUnwaxed;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryEmpty;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryInteraction;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryItemUsed;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryMobBorn;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryMobKilled;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryMovementAnomaly;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryMovementCorrected;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryPatternRemoved;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryPetDied;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryPiglinBarter;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryPlayerDied;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryPoiCauldronUsed;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryPortalCreated;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryPortalUsed;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryRaidUpdate;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetrySlashCommand;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryTargetBlockHit;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\LegacyTelemetryEventType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\LegacyTelemetryEventPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class LegacyTelemetryEventCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : LegacyTelemetryEventPacket{
        $pk = new LegacyTelemetryEventPacket();
        $pk->actorUniqueId = CodecHelper::readActorUniqueId($in);
        $pk->type = LegacyTelemetryEventType::fromPacket(VarInt::readSignedInt($in));
        $pk->usePlayerId = CodecHelper::readBool($in);
        $pk->data = match($pk->type){
            LegacyTelemetryEventType::ACHIEVEMENT_AWARDED => new LegacyTelemetryAchievement(
                achievementId: VarInt::readSignedInt($in)
            ),
            LegacyTelemetryEventType::ENTITY_INTERACT => new LegacyTelemetryInteraction(
                interactedActorId: 0,
                interactionType: VarInt::readSignedInt($in),
                actorType: VarInt::readSignedInt($in),
                actorVariant: VarInt::readSignedInt($in),
                actorColor: Byte::readUnsigned($in)
            ),
            LegacyTelemetryEventType::PORTAL_BUILT => new LegacyTelemetryPortalCreated(
                dimensionId: VarInt::readSignedInt($in)
            ),
            LegacyTelemetryEventType::PORTAL_USED => new LegacyTelemetryPortalUsed(
                sourceDimensionId: VarInt::readSignedInt($in),
                targetDimensionId: VarInt::readSignedInt($in)
            ),
            LegacyTelemetryEventType::MOB_KILLED => new LegacyTelemetryMobKilled(
                instigatorActorId: CodecHelper::readActorUniqueId($in),
                targetActorId: CodecHelper::readActorUniqueId($in),
                instigatorChildActorType: VarInt::readSignedInt($in),
                damageSource: VarInt::readSignedInt($in),
                tradeTier: VarInt::readSignedInt($in),
                traderName: CodecHelper::readString($in)
            ),
            LegacyTelemetryEventType::CAULDRON_USED => new LegacyTelemetryCauldronUsed(
                contentsColor: VarInt::readUnsignedInt($in),
                contentsType: VarInt::readSignedInt($in),
                fillLevel: VarInt::readSignedInt($in)
            ),
            LegacyTelemetryEventType::PLAYER_DEATH => new LegacyTelemetryPlayerDied(
                instigatorActorId: VarInt::readSignedInt($in),
                instigatorMobVariant: VarInt::readSignedInt($in),
                damageSource: VarInt::readSignedInt($in),
                diedInRaid: CodecHelper::readBool($in)
            ),
            LegacyTelemetryEventType::BOSS_KILLED => new LegacyTelemetryBossKilled(
                bossActorId: CodecHelper::readActorUniqueId($in),
                partySize: VarInt::readSignedInt($in),
                bossType: VarInt::readSignedInt($in)
            ),
            LegacyTelemetryEventType::AGENT_COMMAND => new LegacyTelemetryAgentCommand(
                result: VarInt::readSignedInt($in),
                resultNumber: VarInt::readSignedInt($in),
                commandName: CodecHelper::readString($in),
                resultKey: CodecHelper::readString($in),
                resultString: CodecHelper::readString($in)
            ),
            LegacyTelemetryEventType::COMMAND_EXECUTED => new LegacyTelemetrySlashCommand(
                successCount: VarInt::readSignedInt($in),
                errorCount: VarInt::readSignedInt($in),
                commandName: CodecHelper::readString($in),
                errorList: CodecHelper::readString($in)
            ),
            LegacyTelemetryEventType::MOB_BORN => new LegacyTelemetryMobBorn(
                actorType: VarInt::readSignedInt($in),
                actorVariant: VarInt::readSignedInt($in),
                color: Byte::readUnsigned($in)
            ),
            LegacyTelemetryEventType::CAULDRON_BLOCK_USED => new LegacyTelemetryPoiCauldronUsed(
                interactionType: VarInt::readSignedInt($in),
                itemId: VarInt::readSignedInt($in)
            ),
            LegacyTelemetryEventType::COMPOSTER_BLOCK_USED => new LegacyTelemetryComposterUsed(
                interactionType: VarInt::readSignedInt($in),
                itemId: VarInt::readSignedInt($in)
            ),
            LegacyTelemetryEventType::BELL_BLOCK_USED => new LegacyTelemetryBellUsed(
                itemId: VarInt::readSignedInt($in)
            ),
            LegacyTelemetryEventType::ACTOR_DEFINITION => new LegacyTelemetryActorDefinition(
                eventName: CodecHelper::readString($in)
            ),
            LegacyTelemetryEventType::RAID_UPDATE => new LegacyTelemetryRaidUpdate(
                currentWave: VarInt::readSignedInt($in),
                totalWaves: VarInt::readSignedInt($in),
                success: CodecHelper::readBool($in)
            ),
            LegacyTelemetryEventType::TARGET_BLOCK_HIT => new LegacyTelemetryTargetBlockHit(
                redstoneLevel: VarInt::readSignedInt($in)
            ),
            LegacyTelemetryEventType::PIGLIN_BARTER => new LegacyTelemetryPiglinBarter(
                itemId: VarInt::readSignedInt($in),
                wasTargetingBarteringPlayer: CodecHelper::readBool($in)
            ),
            LegacyTelemetryEventType::COPPER_WAXED_OR_UNWAXED => new LegacyTelemetryCopperWaxedOrUnwaxed(
                blockId: VarInt::readSignedInt($in)
            ),
            LegacyTelemetryEventType::CODE_BUILDER_RUNTIME_ACTION => new LegacyTelemetryCodeBuilderRuntimeAction(
                action: CodecHelper::readString($in)
            ),
            LegacyTelemetryEventType::CODE_BUILDER_SCOREBOARD => new LegacyTelemetryCodeBuilderScoreboard(
                objectiveName: CodecHelper::readString($in),
                score: VarInt::readSignedInt($in)
            ),
            LegacyTelemetryEventType::ITEM_USED => new LegacyTelemetryItemUsed(
                itemId: LE::readSignedShort($in),
                itemAux: LE::readSignedInt($in),
                useMethod: LE::readSignedInt($in),
                count: LE::readSignedInt($in)
            ),
            LegacyTelemetryEventType::PLAYER_MOVEMENT_ANOMALY => new LegacyTelemetryMovementAnomaly(
                eventType: Byte::readUnsigned($in),
                observedScore: LE::readFloat($in),
                averagePositionDelta: LE::readFloat($in),
                totalPositionDelta: LE::readFloat($in),
                minPositionDelta: LE::readFloat($in),
                maxPositionDelta: LE::readFloat($in)
            ),
            LegacyTelemetryEventType::PLAYER_MOVEMENT_CORRECTED => new LegacyTelemetryMovementCorrected(
                positionDelta: LE::readFloat($in),
                observedScore: LE::readFloat($in),
                thresholdScore: LE::readFloat($in),
                thresholdDistance: LE::readFloat($in),
                thresholdDuration: VarInt::readSignedInt($in)
            ),
            LegacyTelemetryEventType::PATTERN_REMOVED => new LegacyTelemetryPatternRemoved(
                itemId: VarInt::readSignedInt($in),
                auxValue: VarInt::readSignedInt($in),
                patternsSize: VarInt::readSignedInt($in),
                patternIndex: VarInt::readSignedInt($in),
                patternColor: VarInt::readSignedInt($in)
            ),
            LegacyTelemetryEventType::PET_DIED => new LegacyTelemetryPetDied(
                killedByOwner: CodecHelper::readBool($in),
                killerActorId: CodecHelper::readActorUniqueId($in),
                petActorId: CodecHelper::readActorUniqueId($in),
                damageSource: VarInt::readSignedInt($in),
                petType: VarInt::readSignedInt($in)
            ),
            default => new LegacyTelemetryEmpty()
        };
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof LegacyTelemetryEventPacket);
        if($pk->data === null){
            throw new \LogicException("LegacyTelemetryEvent requires data");
        }
        CodecHelper::writeActorUniqueId($out, $pk->actorUniqueId);
        VarInt::writeSignedInt($out, $pk->type->toPacket());
        CodecHelper::writeBool($out, $pk->usePlayerId);

        $data = $pk->data;
        if($data instanceof LegacyTelemetryAchievement){
            VarInt::writeSignedInt($out, $data->achievementId);
        }elseif($data instanceof LegacyTelemetryInteraction){
            VarInt::writeSignedInt($out, $data->interactionType);
            VarInt::writeSignedInt($out, $data->actorType);
            VarInt::writeSignedInt($out, $data->actorVariant);
            Byte::writeUnsigned($out, $data->actorColor);
        }elseif($data instanceof LegacyTelemetryPortalCreated){
            VarInt::writeSignedInt($out, $data->dimensionId);
        }elseif($data instanceof LegacyTelemetryPortalUsed){
            VarInt::writeSignedInt($out, $data->sourceDimensionId);
            VarInt::writeSignedInt($out, $data->targetDimensionId);
        }elseif($data instanceof LegacyTelemetryMobKilled){
            CodecHelper::writeActorUniqueId($out, $data->instigatorActorId);
            CodecHelper::writeActorUniqueId($out, $data->targetActorId);
            VarInt::writeSignedInt($out, $data->instigatorChildActorType);
            VarInt::writeSignedInt($out, $data->damageSource);
            VarInt::writeSignedInt($out, $data->tradeTier);
            CodecHelper::writeString($out, $data->traderName);
        }elseif($data instanceof LegacyTelemetryCauldronUsed){
            VarInt::writeUnsignedInt($out, $data->contentsColor);
            VarInt::writeSignedInt($out, $data->contentsType);
            VarInt::writeSignedInt($out, $data->fillLevel);
        }elseif($data instanceof LegacyTelemetryPlayerDied){
            VarInt::writeSignedInt($out, $data->instigatorActorId);
            VarInt::writeSignedInt($out, $data->instigatorMobVariant);
            VarInt::writeSignedInt($out, $data->damageSource);
            CodecHelper::writeBool($out, $data->diedInRaid);
        }elseif($data instanceof LegacyTelemetryBossKilled){
            CodecHelper::writeActorUniqueId($out, $data->bossActorId);
            VarInt::writeSignedInt($out, $data->partySize);
            VarInt::writeSignedInt($out, $data->bossType);
        }elseif($data instanceof LegacyTelemetryAgentCommand){
            VarInt::writeSignedInt($out, $data->result);
            VarInt::writeSignedInt($out, $data->resultNumber);
            CodecHelper::writeString($out, $data->commandName);
            CodecHelper::writeString($out, $data->resultKey);
            CodecHelper::writeString($out, $data->resultString);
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
            VarInt::writeSignedInt($out, $data->interactionType);
            VarInt::writeSignedInt($out, $data->itemId);
        }elseif($data instanceof LegacyTelemetryComposterUsed){
            VarInt::writeSignedInt($out, $data->interactionType);
            VarInt::writeSignedInt($out, $data->itemId);
        }elseif($data instanceof LegacyTelemetryBellUsed){
            VarInt::writeSignedInt($out, $data->itemId);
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
        }elseif($data instanceof LegacyTelemetryPatternRemoved){
            VarInt::writeSignedInt($out, $data->itemId);
            VarInt::writeSignedInt($out, $data->auxValue);
            VarInt::writeSignedInt($out, $data->patternsSize);
            VarInt::writeSignedInt($out, $data->patternIndex);
            VarInt::writeSignedInt($out, $data->patternColor);
        }elseif($data instanceof LegacyTelemetryPetDied){
            CodecHelper::writeBool($out, $data->killedByOwner);
            CodecHelper::writeActorUniqueId($out, $data->killerActorId);
            CodecHelper::writeActorUniqueId($out, $data->petActorId);
            VarInt::writeSignedInt($out, $data->damageSource);
            VarInt::writeSignedInt($out, $data->petType);
        }elseif($data instanceof LegacyTelemetryMovementAnomaly){
            Byte::writeUnsigned($out, $data->eventType);
            LE::writeFloat($out, $data->observedScore);
            LE::writeFloat($out, $data->averagePositionDelta);
            LE::writeFloat($out, $data->totalPositionDelta);
            LE::writeFloat($out, $data->minPositionDelta);
            LE::writeFloat($out, $data->maxPositionDelta);
        }elseif($data instanceof LegacyTelemetryMovementCorrected){
            LE::writeFloat($out, $data->positionDelta);
            LE::writeFloat($out, $data->observedScore);
            LE::writeFloat($out, $data->thresholdScore);
            LE::writeFloat($out, $data->thresholdDistance);
            VarInt::writeSignedInt($out, $data->thresholdDuration);
        }
    }
}