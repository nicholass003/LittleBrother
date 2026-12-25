<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v2193\Serializer;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\AttributeEnvironment;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\AttributeValue;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\NoiseAlignment;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\NoiseAlignmentType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class AttributeEnvironmentSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : AttributeEnvironment{
		$name = CodecHelper::readString($in);

		$fromAttribute = CodecHelper::readOptional($in, fn(ByteBufferReader $in) => $codec->read(AttributeValue::class, $in));
		$attribute = $codec->read(AttributeValue::class, $in);
		$toAttribute = CodecHelper::readOptional($in, fn(ByteBufferReader $in) => $codec->read(AttributeValue::class, $in));

		$currentTransitionTicks = LE::readUnsignedInt($in);
		$totalTransitionTicks = LE::readUnsignedInt($in);
		$easeType = CodecHelper::readString($in);
		$localTransitionTicks = LE::readUnsignedInt($in);
		$noiseTransition = CodecHelper::readBool($in);
		$noiseAlignment = $codec->read(NoiseAlignment::class, $in);

		return new AttributeEnvironment(
			name: $name,
			fromAttribute: $fromAttribute,
			attribute: $attribute,
			toAttribute: $toAttribute,
			currentTransitionTicks: $currentTransitionTicks,
			totalTransitionTicks: $totalTransitionTicks,
			easeType: $easeType,
			localTransitionTicks: $localTransitionTicks,
			noiseTransition: $noiseTransition,
			noiseAlignment: $noiseAlignment
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof AttributeEnvironment);

		CodecHelper::writeString($out, $data->name);

		CodecHelper::writeOptional($out, $data->fromAttribute, fn(ByteBufferWriter $out, AttributeValue $value) => $codec->write(AttributeValue::class, $out, $value));
		$codec->write(AttributeValue::class, $out, $data->attribute);
		CodecHelper::writeOptional($out, $data->toAttribute, fn(ByteBufferWriter $out, AttributeValue $value) => $codec->write(AttributeValue::class, $out, $value));

		LE::writeUnsignedInt($out, $data->currentTransitionTicks);
		LE::writeUnsignedInt($out, $data->totalTransitionTicks);
		CodecHelper::writeString($out, $data->easeType);
		LE::writeUnsignedInt($out, $data->localTransitionTicks);
		CodecHelper::writeBool($out, $data->noiseTransition);
		$codec->write(NoiseAlignment::class, $out, $data->noiseAlignment ?? new NoiseAlignment(NoiseAlignmentType::MIN_LOCAL_TRANSITION_END, -1));
	}
}