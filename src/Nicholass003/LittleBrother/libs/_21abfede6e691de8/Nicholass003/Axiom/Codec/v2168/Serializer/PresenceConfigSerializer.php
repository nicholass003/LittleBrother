<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\v2168\Serializer;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\PresenceConfig;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * v2168: only the optional rich presence id remains.
 */
class PresenceConfigSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : PresenceConfig{
		return new PresenceConfig(
			experienceName: null,
			worldName: null,
			richPresenceId: CodecHelper::readOptional($in, CodecHelper::readString(...))
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof PresenceConfig);
		CodecHelper::writeOptional($out, $data->richPresenceId, CodecHelper::writeString(...));
	}
}