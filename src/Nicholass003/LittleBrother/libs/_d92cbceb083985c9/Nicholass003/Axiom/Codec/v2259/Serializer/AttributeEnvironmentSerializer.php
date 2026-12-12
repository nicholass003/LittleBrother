<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v2259\Serializer;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\AttributeEnvironment;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\AttributeEnvironmentConstant;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\AttributeEnvironmentNoiseTransition;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\AttributeEnvironmentNoiseTransitionSettings;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\AttributeEnvironmentPayload;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\AttributeEnvironmentTransition;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\AttributeEnvironmentTransitionSettings;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\AttributeValue;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\AttributeValueBool;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\AttributeValueColor;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\AttributeValueFloat;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\AttributeValueString;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\NoiseAlignment;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Enum\AttributeEnvironmentPayloadType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Enum\AttributeValueType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Enum\CameraSetInstructionEaseType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Enum\NoiseAlignmentType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

/**
 * Wire layout (v2225): name, VarInt payload type, payload (constant / transition / noise transition).
 *
 * The flat properties of {@see AttributeEnvironment} are filled from the payload on read (best effort) so the value can
 * still be translated to older protocols, and the payload is derived from them on write when it is not set.
 */
class AttributeEnvironmentSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : AttributeEnvironment{
		$name = CodecHelper::readString($in);

		$rawType = VarInt::readUnsignedInt($in);
		$type = AttributeEnvironmentPayloadType::tryFrom($rawType) ?? throw new \RuntimeException("Unknown AttributeEnvironmentPayload type $rawType");

		$payload = match($type){
			AttributeEnvironmentPayloadType::CONSTANT => new AttributeEnvironmentConstant($this->readValue($in, $codec)),
			AttributeEnvironmentPayloadType::TRANSITION => new AttributeEnvironmentTransition(
				$this->readValue($in, $codec),
				$this->readValue($in, $codec),
				$this->readTransitionSettings($in)
			),
			AttributeEnvironmentPayloadType::NOISE_TRANSITION => new AttributeEnvironmentNoiseTransition(
				$this->readValue($in, $codec),
				$this->readValue($in, $codec),
				$this->readNoiseTransitionSettings($in, $codec)
			),
		};

		return $this->toEnvironment($name, $payload);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof AttributeEnvironment);

		$payload = $data->payload ?? $this->toPayload($data);

		CodecHelper::writeString($out, $data->name);

		if($payload instanceof AttributeEnvironmentConstant){
			VarInt::writeUnsignedInt($out, AttributeEnvironmentPayloadType::CONSTANT->value);
			$this->writeValue($out, $payload->attribute, $codec);
		}elseif($payload instanceof AttributeEnvironmentTransition){
			VarInt::writeUnsignedInt($out, AttributeEnvironmentPayloadType::TRANSITION->value);
			$this->writeValue($out, $payload->fromAttribute, $codec);
			$this->writeValue($out, $payload->toAttribute, $codec);
			$this->writeTransitionSettings($out, $payload->settings);
		}elseif($payload instanceof AttributeEnvironmentNoiseTransition){
			VarInt::writeUnsignedInt($out, AttributeEnvironmentPayloadType::NOISE_TRANSITION->value);
			$this->writeValue($out, $payload->fromAttribute, $codec);
			$this->writeValue($out, $payload->toAttribute, $codec);
			$this->writeNoiseTransitionSettings($out, $payload->settings, $codec);
		}else{
			throw new \InvalidArgumentException("Unknown AttributeEnvironmentPayload class " . $payload::class);
		}
	}

	private function readValue(ByteBufferReader $in, CodecType $codec) : AttributeValue{
		$type = AttributeValueType::fromWireId(VarInt::readUnsignedInt($in));
		return match($type){
			AttributeValueType::BOOL => $codec->read(AttributeValueBool::class, $in),
			AttributeValueType::FLOAT => $codec->read(AttributeValueFloat::class, $in),
			AttributeValueType::COLOR => $codec->read(AttributeValueColor::class, $in),
			AttributeValueType::STRING => $codec->read(AttributeValueString::class, $in),
			default => throw new \RuntimeException("Unknown AttributeValue type"),
		};
	}

	private function writeValue(ByteBufferWriter $out, AttributeValue $value, CodecType $codec) : void{
		VarInt::writeUnsignedInt($out, $value->type->toWireId());
		match(true){
			$value instanceof AttributeValueBool => $codec->write(AttributeValueBool::class, $out, $value),
			$value instanceof AttributeValueFloat => $codec->write(AttributeValueFloat::class, $out, $value),
			$value instanceof AttributeValueColor => $codec->write(AttributeValueColor::class, $out, $value),
			$value instanceof AttributeValueString => $codec->write(AttributeValueString::class, $out, $value),
			default => throw new \RuntimeException("Unknown AttributeValue type"),
		};
	}

	private function readEase(ByteBufferReader $in) : CameraSetInstructionEaseType{
		$raw = VarInt::readSignedInt($in);
		$ease = CameraSetInstructionEaseType::safe($raw);
		if($ease === CameraSetInstructionEaseType::UNKNOWN){
			throw new \RuntimeException("Unknown ease type $raw");
		}
		return $ease;
	}

	private function readTransitionSettings(ByteBufferReader $in) : AttributeEnvironmentTransitionSettings{
		return new AttributeEnvironmentTransitionSettings(
			totalTransitionTicks: VarInt::readUnsignedInt($in),
			currentTransitionTicks: VarInt::readUnsignedInt($in),
			easeType: $this->readEase($in),
			clockName: CodecHelper::readString($in)
		);
	}

	private function writeTransitionSettings(ByteBufferWriter $out, AttributeEnvironmentTransitionSettings $settings) : void{
		VarInt::writeUnsignedInt($out, $settings->totalTransitionTicks);
		VarInt::writeUnsignedInt($out, $settings->currentTransitionTicks);
		VarInt::writeSignedInt($out, $settings->easeType->value);
		CodecHelper::writeString($out, $settings->clockName);
	}

	private function readNoiseTransitionSettings(ByteBufferReader $in, CodecType $codec) : AttributeEnvironmentNoiseTransitionSettings{
		return new AttributeEnvironmentNoiseTransitionSettings(
			totalTransitionTicks: VarInt::readUnsignedInt($in),
			currentTransitionTicks: VarInt::readUnsignedInt($in),
			easeType: $this->readEase($in),
			clockName: CodecHelper::readString($in),
			localTransitionTicks: VarInt::readUnsignedInt($in),
			noiseName: CodecHelper::readString($in),
			noiseAlignment: $codec->read(NoiseAlignment::class, $in)
		);
	}

	private function writeNoiseTransitionSettings(ByteBufferWriter $out, AttributeEnvironmentNoiseTransitionSettings $settings, CodecType $codec) : void{
		VarInt::writeUnsignedInt($out, $settings->totalTransitionTicks);
		VarInt::writeUnsignedInt($out, $settings->currentTransitionTicks);
		VarInt::writeSignedInt($out, $settings->easeType->value);
		CodecHelper::writeString($out, $settings->clockName);
		VarInt::writeUnsignedInt($out, $settings->localTransitionTicks);
		CodecHelper::writeString($out, $settings->noiseName);
		$codec->write(NoiseAlignment::class, $out, $settings->noiseAlignment);
	}

	/** Builds the legacy flat representation from a payload (best effort). */
	private function toEnvironment(string $name, AttributeEnvironmentPayload $payload) : AttributeEnvironment{
		if($payload instanceof AttributeEnvironmentConstant){
			return new AttributeEnvironment(
				name: $name,
				fromAttribute: null,
				attribute: $payload->attribute,
				toAttribute: null,
				currentTransitionTicks: 0,
				totalTransitionTicks: 0,
				easeType: CameraSetInstructionEaseType::LINEAR->toString(),
				payload: $payload
			);
		}
		if($payload instanceof AttributeEnvironmentTransition){
			return new AttributeEnvironment(
				name: $name,
				fromAttribute: $payload->fromAttribute,
				attribute: $payload->toAttribute,
				toAttribute: $payload->toAttribute,
				currentTransitionTicks: $payload->settings->currentTransitionTicks,
				totalTransitionTicks: $payload->settings->totalTransitionTicks,
				easeType: $payload->settings->easeType->toString(),
				payload: $payload
			);
		}
		if($payload instanceof AttributeEnvironmentNoiseTransition){
			return new AttributeEnvironment(
				name: $name,
				fromAttribute: $payload->fromAttribute,
				attribute: $payload->toAttribute,
				toAttribute: $payload->toAttribute,
				currentTransitionTicks: $payload->settings->currentTransitionTicks,
				totalTransitionTicks: $payload->settings->totalTransitionTicks,
				easeType: $payload->settings->easeType->toString(),
				localTransitionTicks: $payload->settings->localTransitionTicks,
				noiseTransition: true,
				noiseAlignment: $payload->settings->noiseAlignment,
				payload: $payload
			);
		}
		throw new \InvalidArgumentException("Unknown AttributeEnvironmentPayload class " . $payload::class);
	}

	/** Derives a payload from the legacy flat representation (used when the environment comes from an older protocol). */
	private function toPayload(AttributeEnvironment $env) : AttributeEnvironmentPayload{
		if($env->fromAttribute === null && $env->toAttribute === null){
			return new AttributeEnvironmentConstant($env->attribute);
		}

		$from = $env->fromAttribute ?? $env->attribute;
		$to = $env->toAttribute ?? $env->attribute;
		$ease = CameraSetInstructionEaseType::fromString($env->easeType);

		if($env->noiseTransition){
			return new AttributeEnvironmentNoiseTransition($from, $to, new AttributeEnvironmentNoiseTransitionSettings(
				$env->totalTransitionTicks,
				$env->currentTransitionTicks,
				$ease,
				"",
				$env->localTransitionTicks,
				"",
				$env->noiseAlignment ?? new NoiseAlignment(NoiseAlignmentType::MIN_LOCAL_TRANSITION_END, -1)
			));
		}

		return new AttributeEnvironmentTransition($from, $to, new AttributeEnvironmentTransitionSettings(
			$env->totalTransitionTicks,
			$env->currentTransitionTicks,
			$ease,
			""
		));
	}
}