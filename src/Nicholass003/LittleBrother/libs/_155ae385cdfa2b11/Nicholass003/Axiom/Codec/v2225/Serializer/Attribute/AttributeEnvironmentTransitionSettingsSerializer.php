<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2225\Serializer\Attribute;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeEnvironmentTransitionSettings;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\CameraSetInstructionEaseType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class AttributeEnvironmentTransitionSettingsSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : AttributeEnvironmentTransitionSettings{
		return new AttributeEnvironmentTransitionSettings(
			totalTransitionTicks: VarInt::readUnsignedInt($in),
			currentTransitionTicks: VarInt::readUnsignedInt($in),
			easeType: CameraSetInstructionEaseType::fromOrdinal(VarInt::readSignedInt($in)),
			clockName: CodecHelper::readString($in)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof AttributeEnvironmentTransitionSettings);

		VarInt::writeUnsignedInt($out, $data->totalTransitionTicks);
		VarInt::writeUnsignedInt($out, $data->currentTransitionTicks);
		VarInt::writeSignedInt($out, $data->easeType->toOrdinal());
		CodecHelper::writeString($out, $data->clockName);
	}
}