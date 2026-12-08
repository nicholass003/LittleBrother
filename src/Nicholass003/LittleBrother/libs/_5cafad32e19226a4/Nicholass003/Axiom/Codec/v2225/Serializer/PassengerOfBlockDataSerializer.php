<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\v2225\Serializer;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\PassengerOfBlockData;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Enum\EmoteType;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class PassengerOfBlockDataSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : PassengerOfBlockData{
		return new PassengerOfBlockData(
			blockPosition: CodecHelper::readSignedBlockPosition($in),
			offset: CodecHelper::readVec3($in),
			rotation: LE::readFloat($in),
			rotationLimit: LE::readFloat($in),
			emoteType: EmoteType::fromPacket(Byte::readUnsigned($in))
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof PassengerOfBlockData);

		CodecHelper::writeSignedBlockPosition($out, $data->blockPosition);
		CodecHelper::writeVec3($out, $data->offset);
		LE::writeFloat($out, $data->rotation);
		LE::writeFloat($out, $data->rotationLimit);
		Byte::writeUnsigned($out, $data->emoteType->toPacket());
	}
}