<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Attribute;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\AttributeEnvironmentNoiseTransitionSettings;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\NoiseAlignment;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\CameraSetInstructionEaseType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class AttributeEnvironmentNoiseTransitionSettingsSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : AttributeEnvironmentNoiseTransitionSettings{
		return new AttributeEnvironmentNoiseTransitionSettings(
			totalTransitionTicks: VarInt::readUnsignedInt($in),
			currentTransitionTicks: VarInt::readUnsignedInt($in),
			easeType: CameraSetInstructionEaseType::fromOrdinal(VarInt::readSignedInt($in)),
			clockName: CodecHelper::readString($in),
			localTransitionTicks: VarInt::readUnsignedInt($in),
			noiseName: CodecHelper::readString($in),
			noiseAlignment: $codec->read(NoiseAlignment::class, $in)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof AttributeEnvironmentNoiseTransitionSettings);

		VarInt::writeUnsignedInt($out, $data->totalTransitionTicks);
		VarInt::writeUnsignedInt($out, $data->currentTransitionTicks);
		VarInt::writeSignedInt($out, $data->easeType->toOrdinal());
		CodecHelper::writeString($out, $data->clockName);
		VarInt::writeUnsignedInt($out, $data->localTransitionTicks);
		CodecHelper::writeString($out, $data->noiseName);
		$codec->write(NoiseAlignment::class, $out, $data->noiseAlignment);
	}
}