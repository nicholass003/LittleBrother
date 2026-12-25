<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2168\Serializer\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\DeprecatedCraftingResultsEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\DeprecatedCraftingResultsStackRequestAction;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\ItemDescriptor;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class DeprecatedCraftingResultsStackRequestActionSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : DeprecatedCraftingResultsStackRequestAction{
		$entries = CodecHelper::readList($in, fn(ByteBufferReader $in) => new DeprecatedCraftingResultsEntry(
			descriptor: $codec->read(ItemDescriptor::class, $in),
			count: LE::readUnsignedShort($in),
			blockRuntimeId: VarInt::readUnsignedInt($in),
			rawExtraData: CodecHelper::readString($in)
		));

		return new DeprecatedCraftingResultsStackRequestAction(
			results: [],
			iterations: Byte::readUnsigned($in),
			entries: $entries
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof DeprecatedCraftingResultsStackRequestAction);

		//actions from older protocols only know numeric item ids, which cannot be expressed as a descriptor here
		$entries = $data->entries ?? array_map(fn(ItemStack $item) => new DeprecatedCraftingResultsEntry(
			descriptor: null,
			count: $item->count,
			blockRuntimeId: $item->blockRuntimeId & 0xffffffff,
			rawExtraData: $item->rawExtraData
		), $data->results);

		CodecHelper::writeList($out, $entries, function(ByteBufferWriter $out, DeprecatedCraftingResultsEntry $entry) use ($codec) : void{
			$codec->write(ItemDescriptor::class, $out, $entry->descriptor);
			LE::writeUnsignedShort($out, $entry->count);
			VarInt::writeUnsignedInt($out, $entry->blockRuntimeId);
			CodecHelper::writeString($out, $entry->rawExtraData);
		});
		Byte::writeUnsigned($out, $data->iterations);
	}
}