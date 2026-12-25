<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v2168\Serializer\Inventory;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Inventory\NetworkInventoryAction;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\InventoryActionSourceType;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class NetworkInventoryActionSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : NetworkInventoryAction{
		$sourceType = InventoryActionSourceType::fromPacket(VarInt::readUnsignedInt($in));

		$windowId = CodecHelper::readDoubleOptional($in, Byte::readSigned(...));
		$sourceFlags = CodecHelper::readDoubleOptional($in, VarInt::readUnsignedInt(...));

		return new NetworkInventoryAction(
			$sourceType,
			$windowId,
			$sourceFlags,
			inventorySlot: VarInt::readUnsignedInt($in),
			oldItem: $codec->read(ItemStackWrapper::class, $in),
			newItem: $codec->read(ItemStackWrapper::class, $in)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof NetworkInventoryAction);

		VarInt::writeUnsignedInt($out, $data->sourceType->toPacket());

		$needsWindowId = $data->sourceType === InventoryActionSourceType::CONTAINER || $data->sourceType === InventoryActionSourceType::TODO;
		if($needsWindowId && $data->windowId === null){
			throw new \InvalidArgumentException("Window ID required for source type " . $data->sourceType->name);
		}

		CodecHelper::writeDoubleOptional($out, $needsWindowId ? $data->windowId : null, Byte::writeSigned(...));
		CodecHelper::writeDoubleOptional(
			$out,
			$data->sourceType === InventoryActionSourceType::WORLD ? $data->sourceFlags : null,
			VarInt::writeUnsignedInt(...)
		);

		VarInt::writeUnsignedInt($out, $data->inventorySlot);
		$codec->write(ItemStackWrapper::class, $out, $data->oldItem);
		$codec->write(ItemStackWrapper::class, $out, $data->newItem);
	}
}