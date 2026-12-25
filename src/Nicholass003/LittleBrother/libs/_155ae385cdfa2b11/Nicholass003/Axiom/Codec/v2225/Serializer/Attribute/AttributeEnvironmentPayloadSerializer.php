<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2225\Serializer\Attribute;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeEnvironmentConstant;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeEnvironmentNoiseTransition;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeEnvironmentNoiseTransitionSettings;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeEnvironmentPayload;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeEnvironmentTransition;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeEnvironmentTransitionSettings;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeValue;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\AttributeEnvironmentPayloadType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class AttributeEnvironmentPayloadSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : AttributeEnvironmentPayload{
		return match(AttributeEnvironmentPayloadType::fromPacket(VarInt::readUnsignedInt($in))){
			AttributeEnvironmentPayloadType::CONSTANT => new AttributeEnvironmentConstant(
				$codec->read(AttributeValue::class, $in)
			),
			AttributeEnvironmentPayloadType::TRANSITION => new AttributeEnvironmentTransition(
				$codec->read(AttributeValue::class, $in),
				$codec->read(AttributeValue::class, $in),
				$codec->read(AttributeEnvironmentTransitionSettings::class, $in)
			),
			AttributeEnvironmentPayloadType::NOISE_TRANSITION => new AttributeEnvironmentNoiseTransition(
				$codec->read(AttributeValue::class, $in),
				$codec->read(AttributeValue::class, $in),
				$codec->read(AttributeEnvironmentNoiseTransitionSettings::class, $in)
			)
		};
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof AttributeEnvironmentPayload);

		if($data instanceof AttributeEnvironmentConstant){
			VarInt::writeUnsignedInt($out, AttributeEnvironmentPayloadType::CONSTANT->toPacket());
			$codec->write(AttributeValue::class, $out, $data->attribute);
		}elseif($data instanceof AttributeEnvironmentTransition){
			VarInt::writeUnsignedInt($out, AttributeEnvironmentPayloadType::TRANSITION->toPacket());
			$codec->write(AttributeValue::class, $out, $data->fromAttribute);
			$codec->write(AttributeValue::class, $out, $data->toAttribute);
			$codec->write(AttributeEnvironmentTransitionSettings::class, $out, $data->settings);
		}elseif($data instanceof AttributeEnvironmentNoiseTransition){
			VarInt::writeUnsignedInt($out, AttributeEnvironmentPayloadType::NOISE_TRANSITION->toPacket());
			$codec->write(AttributeValue::class, $out, $data->fromAttribute);
			$codec->write(AttributeValue::class, $out, $data->toAttribute);
			$codec->write(AttributeEnvironmentNoiseTransitionSettings::class, $out, $data->settings);
		}else{
			throw new \InvalidArgumentException("Unknown AttributeEnvironmentPayload class " . $data::class);
		}
	}
}