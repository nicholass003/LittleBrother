<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\v2259\Serializer\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftDiscPressStackRequestAction;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class CraftDiscPressStackRequestActionSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : CraftDiscPressStackRequestAction{
		return new CraftDiscPressStackRequestAction(
			trackSoundEventId: CodecHelper::readString($in),
			numCrafts: Byte::readUnsigned($in)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof CraftDiscPressStackRequestAction);

		CodecHelper::writeString($out, $data->trackSoundEventId);
		Byte::writeUnsigned($out, $data->numCrafts);
	}
}