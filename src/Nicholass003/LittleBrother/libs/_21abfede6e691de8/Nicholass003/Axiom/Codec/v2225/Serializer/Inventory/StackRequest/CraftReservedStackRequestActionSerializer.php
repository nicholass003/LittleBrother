<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\v2225\Serializer\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftReservedStackRequestAction;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class CraftReservedStackRequestActionSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : CraftReservedStackRequestAction{
		return new CraftReservedStackRequestAction(
			reservedId: CodecHelper::readString($in),
			numCrafts: Byte::readUnsigned($in)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof CraftReservedStackRequestAction);

		CodecHelper::writeString($out, $data->reservedId);
		Byte::writeUnsigned($out, $data->numCrafts);
	}
}