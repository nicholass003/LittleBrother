<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v428\Serializer\Inventory;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory\NetworkInventoryAction;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\InventoryActionSourceType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class NetworkInventoryActionSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec, bool $hasNetId = false) : NetworkInventoryAction{
		$sourceType = InventoryActionSourceType::fromPacket(VarInt::readUnsignedInt($in));

		$windowId = null;
		$sourceFlags = null;

		match($sourceType){
			InventoryActionSourceType::CONTAINER => $windowId = VarInt::readSignedInt($in),
			InventoryActionSourceType::WORLD => $sourceFlags = VarInt::readUnsignedInt($in),
			InventoryActionSourceType::GLOBAL, InventoryActionSourceType::CREATIVE => null,
			InventoryActionSourceType::TODO => $windowId = VarInt::readSignedInt($in)
		};

		$inventorySlot = VarInt::readUnsignedInt($in);
		$oldItem = $codec->read(ItemStackWrapper::class, $in);
		$newItem = $codec->read(ItemStack::class, $in);
		return new NetworkInventoryAction(
			$sourceType,
			$windowId,
			$sourceFlags,
			$inventorySlot,
			$oldItem,
			new ItemStackWrapper($hasNetId ? CodecHelper::readServerItemStackId($in) : 0, $newItem)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec, bool $hasNetId = false) : void{
		assert($data instanceof NetworkInventoryAction);

		VarInt::writeUnsignedInt($out, $data->sourceType->toPacket());

		match($data->sourceType){
			InventoryActionSourceType::CONTAINER => VarInt::writeSignedInt($out, $data->windowId ?? throw new \InvalidArgumentException("Window ID required for source type " . $data->sourceType->name)),
			InventoryActionSourceType::WORLD => VarInt::writeUnsignedInt($out, $data->sourceFlags ?? 0),
			InventoryActionSourceType::GLOBAL, InventoryActionSourceType::CREATIVE => null,
			InventoryActionSourceType::TODO => VarInt::writeSignedInt($out, $data->windowId ?? throw new \InvalidArgumentException("Window ID required for source type " . $data->sourceType->name))
		};

		VarInt::writeUnsignedInt($out, $data->inventorySlot);
		$codec->write(ItemStackWrapper::class, $out, $data->oldItem);
		$codec->write(ItemStackWrapper::class, $out, $data->newItem);
		if($hasNetId){
			CodecHelper::writeServerItemStackId($out, $data->newItem->stackId);
		}
	}
}