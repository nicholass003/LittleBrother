<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\v2225\Serializer;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\MatchmakingStateOptions;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class MatchmakingStateOptionsSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : MatchmakingStateOptions{
		return new MatchmakingStateOptions(
			triggeringPlayerName: CodecHelper::readOptional($in, CodecHelper::readString(...)),
			triggeredByLocalPlayer: CodecHelper::readOptional($in, CodecHelper::readBool(...))
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof MatchmakingStateOptions);

		CodecHelper::writeOptional($out, $data->triggeringPlayerName, CodecHelper::writeString(...));
		CodecHelper::writeOptional($out, $data->triggeredByLocalPlayer, CodecHelper::writeBool(...));
	}
}