<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\v2168\Serializer\GameRules;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\IntGameRule;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

/**
 * Since v2168 integer game rules are little-endian in every packet, so $isStartGame no longer matters.
 */
class IntGameRuleSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec, bool $isStartGame = false, bool $isPlayerModifiable = false) : IntGameRule{
		return new IntGameRule(
			value: LE::readUnsignedInt($in),
			isPlayerModifiable: $isPlayerModifiable
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec, bool $isStartGame = false) : void{
		assert($data instanceof IntGameRule);
		LE::writeUnsignedInt($out, $data->value);
	}
}