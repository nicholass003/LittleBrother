<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2225\Serializer;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeEnvironment;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeEnvironmentConstant;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeEnvironmentNoiseTransition;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeEnvironmentNoiseTransitionSettings;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeEnvironmentPayload;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeEnvironmentTransition;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeEnvironmentTransitionSettings;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\NoiseAlignment;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\CameraSetInstructionEaseType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\NoiseAlignmentType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class AttributeEnvironmentSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : AttributeEnvironment{
		$name = CodecHelper::readString($in);
		$payload = $codec->read(AttributeEnvironmentPayload::class, $in);

		// older protocols only know the flat properties
		if($payload instanceof AttributeEnvironmentConstant){
			return new AttributeEnvironment(
				name: $name,
				fromAttribute: null,
				attribute: $payload->attribute,
				toAttribute: null,
				currentTransitionTicks: 0,
				totalTransitionTicks: 0,
				easeType: CameraSetInstructionEaseType::LINEAR->toPacket(),
				payload: $payload
			);
		}
		assert($payload instanceof AttributeEnvironmentTransition || $payload instanceof AttributeEnvironmentNoiseTransition);

		$noiseSettings = $payload instanceof AttributeEnvironmentNoiseTransition ? $payload->settings : null;
		return new AttributeEnvironment(
			name: $name,
			fromAttribute: $payload->fromAttribute,
			attribute: $payload->toAttribute,
			toAttribute: $payload->toAttribute,
			currentTransitionTicks: $payload->settings->currentTransitionTicks,
			totalTransitionTicks: $payload->settings->totalTransitionTicks,
			easeType: $payload->settings->easeType->toPacket(),
			localTransitionTicks: $noiseSettings?->localTransitionTicks ?? 0,
			noiseTransition: $noiseSettings !== null,
			noiseAlignment: $noiseSettings?->noiseAlignment,
			payload: $payload
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof AttributeEnvironment);

		$payload = $data->payload;
		if($payload === null){
			// decoded from an older protocol, which only fills the flat properties
			$from = $data->fromAttribute ?? $data->attribute;
			$to = $data->toAttribute ?? $data->attribute;
			$payload = match(true){
				$data->fromAttribute === null && $data->toAttribute === null => new AttributeEnvironmentConstant($data->attribute),
				$data->noiseTransition => new AttributeEnvironmentNoiseTransition($from, $to, new AttributeEnvironmentNoiseTransitionSettings(
					totalTransitionTicks: $data->totalTransitionTicks,
					currentTransitionTicks: $data->currentTransitionTicks,
					easeType: CameraSetInstructionEaseType::fromPacket($data->easeType),
					clockName: "",
					localTransitionTicks: $data->localTransitionTicks,
					noiseName: "",
					noiseAlignment: $data->noiseAlignment ?? new NoiseAlignment(NoiseAlignmentType::MIN_LOCAL_TRANSITION_END, -1)
				)),
				default => new AttributeEnvironmentTransition($from, $to, new AttributeEnvironmentTransitionSettings(
					totalTransitionTicks: $data->totalTransitionTicks,
					currentTransitionTicks: $data->currentTransitionTicks,
					easeType: CameraSetInstructionEaseType::fromPacket($data->easeType),
					clockName: ""
				))
			};
		}

		CodecHelper::writeString($out, $data->name);
		$codec->write(AttributeEnvironmentPayload::class, $out, $payload);
	}
}