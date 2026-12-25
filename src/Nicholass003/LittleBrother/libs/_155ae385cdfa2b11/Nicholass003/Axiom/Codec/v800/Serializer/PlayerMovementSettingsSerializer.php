<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v800\Serializer;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\PlayerMovementSettingsData;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\ServerAuthMovementMode;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class PlayerMovementSettingsSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : PlayerMovementSettingsData{
		return new PlayerMovementSettingsData(
			movementMode: ServerAuthMovementMode::fromPacket(VarInt::readSignedInt($in)),
			rewindHistorySize: VarInt::readSignedInt($in),
			serverAuthoritativeBlockBreaking: CodecHelper::readBool($in)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof PlayerMovementSettingsData);

		VarInt::writeSignedInt($out, $data->movementMode->toPacket());
		VarInt::writeSignedInt($out, $data->rewindHistorySize);
		CodecHelper::writeBool($out, $data->serverAuthoritativeBlockBreaking);
	}
}