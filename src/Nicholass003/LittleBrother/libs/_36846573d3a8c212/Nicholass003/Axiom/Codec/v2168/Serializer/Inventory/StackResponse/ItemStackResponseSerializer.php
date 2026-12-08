<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\v2168\Serializer\Inventory\StackResponse;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\Inventory\StackResponse\ItemStackResponse;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\Inventory\StackResponse\ItemStackResponseContainerInfo;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Enum\ItemStackResponseResult;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * v2168: the container list is wrapped in a double optional instead of depending on the result code.
 */
class ItemStackResponseSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : ItemStackResponse{
		return new ItemStackResponse(
			result: ItemStackResponseResult::safe(Byte::readUnsigned($in)),
			requestId: CodecHelper::readItemStackRequestId($in),
			containerInfos: CodecHelper::readDoubleOptional($in, fn(ByteBufferReader $in) => CodecHelper::readList($in, fn(ByteBufferReader $in) => $codec->read(ItemStackResponseContainerInfo::class, $in)))
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof ItemStackResponse);
		Byte::writeUnsigned($out, $data->result->value);
		CodecHelper::writeItemStackRequestId($out, $data->requestId);
		$containerInfos = $data->result === ItemStackResponseResult::OK ? $data->containerInfos : null;
		CodecHelper::writeDoubleOptional($out, $containerInfos, fn(ByteBufferWriter $out, array $list) => CodecHelper::writeList($out, $list, fn(ByteBufferWriter $out, ItemStackResponseContainerInfo $info) => $codec->write(ItemStackResponseContainerInfo::class, $out, $info)));
	}
}