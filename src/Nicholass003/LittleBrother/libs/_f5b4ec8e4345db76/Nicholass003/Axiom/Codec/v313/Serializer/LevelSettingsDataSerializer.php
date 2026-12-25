<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v313\Serializer;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\BoolGameRule;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Experiments;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\FloatGameRule;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\IntGameRule;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\LevelSettingsData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\SpawnSettings;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\GameRuleType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;
use pocketmine\utils\Binary;

class LevelSettingsDataSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : LevelSettingsData{
		$seed = VarInt::readSignedInt($in);

		$spawnSettings = new SpawnSettings(
			biomeType: 0,
			biomeName: '',
			dimension: VarInt::readSignedInt($in)
		);

		$generator = VarInt::readSignedInt($in);
		$worldGamemode = VarInt::readSignedInt($in);
		$difficulty = VarInt::readSignedInt($in);
		$spawnPosition = new BlockPosition(
			x: VarInt::readSignedInt($in),
			y: Binary::signInt(VarInt::readUnsignedInt($in)),
			z: VarInt::readSignedInt($in)
		);

		$hasAchievementsDisabled = CodecHelper::readBool($in);

		$time = VarInt::readSignedInt($in);
		$eduEditionOffer = CodecHelper::readBool($in) ? 1 : 0;
		$hasEduFeaturesEnabled = CodecHelper::readBool($in);

		$rainLevel = LE::readFloat($in);
		$lightningLevel = LE::readFloat($in);

		$isMultiplayerGame = CodecHelper::readBool($in);
		$hasLANBroadcast = CodecHelper::readBool($in);
		$hasXboxLiveBroadcast = CodecHelper::readBool($in);

		$commandsEnabled = CodecHelper::readBool($in);
		$isTexturePacksRequired = CodecHelper::readBool($in);

		$gameRules = [];
		$ruleCount = VarInt::readUnsignedInt($in);
		for($i = 0; $i < $ruleCount; ++$i){
			$name = CodecHelper::readString($in);
			$type = GameRuleType::fromPacket(VarInt::readUnsignedInt($in));
			$gameRules[$name] = match($type){
				GameRuleType::BOOL => $codec->get(BoolGameRule::class)->read($in, $codec),
				GameRuleType::INT => $codec->get(IntGameRule::class)->read($in, $codec, true),
				GameRuleType::FLOAT => $codec->get(FloatGameRule::class)->read($in, $codec),
				default => throw new \RuntimeException("Unknown game rule type")
			};
		}

		$hasBonusChestEnabled = CodecHelper::readBool($in);
		$hasStartWithMapEnabled = CodecHelper::readBool($in);

		$hasTrustPlayersEnabled = CodecHelper::readBool($in);
		$defaultPlayerPermission = VarInt::readSignedInt($in);
		$xboxLiveBroadcastMode = VarInt::readSignedInt($in);
		$serverChunkTickRadius = LE::readSignedInt($in);
		$hasPlatformBroadcast = CodecHelper::readBool($in);
		$platformBroadcastMode = VarInt::readSignedInt($in);
		$hasXboxLiveBroadcastIntent = CodecHelper::readBool($in);

		$hasLockedBehaviorPack = CodecHelper::readBool($in);
		$hasLockedResourcePack = CodecHelper::readBool($in);
		$isFromLockedWorldTemplate = CodecHelper::readBool($in);
		$useMsaGamertagsOnly = CodecHelper::readBool($in);
		$isFromWorldTemplate = CodecHelper::readBool($in);
		$isWorldTemplateOptionLocked = CodecHelper::readBool($in);

		return new LevelSettingsData(
			seed: $seed,
			spawnSettings: $spawnSettings,
			generator: $generator,
			worldGamemode: $worldGamemode,
			hardcore: false,
			difficulty: $difficulty,
			spawnPosition: $spawnPosition,
			hasAchievementsDisabled: $hasAchievementsDisabled,
			editorWorldType: 0,
			createdInEditorMode: false,
			exportedFromEditorMode: false,
			time: $time,
			eduEditionOffer: $eduEditionOffer,
			hasEduFeaturesEnabled: $hasEduFeaturesEnabled,
			eduProductUUID: '',
			rainLevel: $rainLevel,
			lightningLevel: $lightningLevel,
			hasConfirmedPlatformLockedContent: false,
			isMultiplayerGame: $isMultiplayerGame,
			hasLANBroadcast: $hasLANBroadcast,
			xboxLiveBroadcastMode: $xboxLiveBroadcastMode,
			platformBroadcastMode: $platformBroadcastMode,
			commandsEnabled: $commandsEnabled,
			isTexturePacksRequired: $isTexturePacksRequired,
			gameRules: $gameRules,
			experiments: new Experiments([], false),
			hasBonusChestEnabled: $hasBonusChestEnabled,
			hasStartWithMapEnabled: $hasStartWithMapEnabled,
			defaultPlayerPermission: $defaultPlayerPermission,
			serverChunkTickRadius: $serverChunkTickRadius,
			hasLockedBehaviorPack: $hasLockedBehaviorPack,
			hasLockedResourcePack: $hasLockedResourcePack,
			isFromLockedWorldTemplate: $isFromLockedWorldTemplate,
			useMsaGamertagsOnly: $useMsaGamertagsOnly,
			isFromWorldTemplate: $isFromWorldTemplate,
			isWorldTemplateOptionLocked: $isWorldTemplateOptionLocked,
			onlySpawnV1Villagers: false,
			disablePersona: false,
			disableCustomSkins: false,
			muteEmoteAnnouncements: false,
			vanillaVersion: '*',
			limitedWorldWidth: 0,
			limitedWorldLength: 0,
			isNewNether: false,
			eduSharedUriResource: null,
			experimentalGameplayOverride: null,
			chatRestrictionLevel: 0,
			disablePlayerInteractions: false,
			hasTrustPlayersEnabled: $hasTrustPlayersEnabled,
			hasXboxLiveBroadcast: $hasXboxLiveBroadcast,
			hasPlatformBroadcast: $hasPlatformBroadcast,
			hasXboxLiveBroadcastIntent: $hasXboxLiveBroadcastIntent
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof LevelSettingsData);

		VarInt::writeSignedInt($out, Binary::signInt($data->seed));

		VarInt::writeSignedInt($out, $data->spawnSettings->dimension);

		VarInt::writeSignedInt($out, $data->generator);
		VarInt::writeSignedInt($out, $data->worldGamemode);
		VarInt::writeSignedInt($out, $data->difficulty);
		VarInt::writeSignedInt($out, $data->spawnPosition->x);
		VarInt::writeUnsignedInt($out, Binary::unsignInt($data->spawnPosition->y));
		VarInt::writeSignedInt($out, $data->spawnPosition->z);

		CodecHelper::writeBool($out, $data->hasAchievementsDisabled);

		VarInt::writeSignedInt($out, $data->time);
		CodecHelper::writeBool($out, $data->eduEditionOffer !== 0);
		CodecHelper::writeBool($out, $data->hasEduFeaturesEnabled);

		LE::writeFloat($out, $data->rainLevel);
		LE::writeFloat($out, $data->lightningLevel);

		CodecHelper::writeBool($out, $data->isMultiplayerGame);
		CodecHelper::writeBool($out, $data->hasLANBroadcast);
		CodecHelper::writeBool($out, $data->hasXboxLiveBroadcast ?? $data->xboxLiveBroadcastMode !== 0);

		CodecHelper::writeBool($out, $data->commandsEnabled);
		CodecHelper::writeBool($out, $data->isTexturePacksRequired);

		VarInt::writeUnsignedInt($out, count($data->gameRules));
		foreach($data->gameRules as $name => $rule){
			CodecHelper::writeString($out, $name);
			$type = match(true){
				$rule instanceof BoolGameRule => GameRuleType::BOOL,
				$rule instanceof IntGameRule => GameRuleType::INT,
				$rule instanceof FloatGameRule => GameRuleType::FLOAT,
				default => throw new \InvalidArgumentException("Unknown game rule class")
			};
			VarInt::writeUnsignedInt($out, $type->toPacket());
			match(true){
				$rule instanceof BoolGameRule => $codec->write(BoolGameRule::class, $out, $rule),
				$rule instanceof IntGameRule => $codec->get(IntGameRule::class)->write($out, $rule, $codec, true),
				$rule instanceof FloatGameRule => $codec->write(FloatGameRule::class, $out, $rule),
				default => throw new \InvalidArgumentException("Unknown game rule class")
			};
		}

		CodecHelper::writeBool($out, $data->hasBonusChestEnabled);
		CodecHelper::writeBool($out, $data->hasStartWithMapEnabled);

		CodecHelper::writeBool($out, $data->hasTrustPlayersEnabled);
		VarInt::writeSignedInt($out, $data->defaultPlayerPermission);
		VarInt::writeSignedInt($out, $data->xboxLiveBroadcastMode);
		LE::writeSignedInt($out, $data->serverChunkTickRadius);
		CodecHelper::writeBool($out, $data->hasPlatformBroadcast ?? $data->platformBroadcastMode !== 0);
		VarInt::writeSignedInt($out, $data->platformBroadcastMode);
		CodecHelper::writeBool($out, $data->hasXboxLiveBroadcastIntent ?? $data->xboxLiveBroadcastMode !== 0);

		CodecHelper::writeBool($out, $data->hasLockedBehaviorPack);
		CodecHelper::writeBool($out, $data->hasLockedResourcePack);
		CodecHelper::writeBool($out, $data->isFromLockedWorldTemplate);
		CodecHelper::writeBool($out, $data->useMsaGamertagsOnly);
		CodecHelper::writeBool($out, $data->isFromWorldTemplate);
		CodecHelper::writeBool($out, $data->isWorldTemplateOptionLocked);
	}
}