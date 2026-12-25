<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v1001\Serializer\Inventory;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory\NetworkInventoryAction;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\InventoryActionSourceType;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class NetworkInventoryActionSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : NetworkInventoryAction{
		$sourceType = InventoryActionSourceType::fromPacket(VarInt::readUnsignedInt($in));

		$windowId = null;
		$sourceFlags = null;

		if(CodecHelper::readBool($in) && CodecHelper::readBool($in)){
			$windowId = Byte::readSigned($in);
		}
		if(CodecHelper::readBool($in) && CodecHelper::readBool($in)){
			$sourceFlags = VarInt::readUnsignedInt($in);
		}

		return new NetworkInventoryAction(
			$sourceType,
			$windowId,
			$sourceFlags,
			VarInt::readUnsignedInt($in),
			$codec->read(ItemStackWrapper::class, $in),
			$codec->read(ItemStackWrapper::class, $in)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof NetworkInventoryAction);

		VarInt::writeUnsignedInt($out, $data->sourceType->toPacket());

		CodecHelper::writeBool($out, true);
		if($data->sourceType === InventoryActionSourceType::CONTAINER || $data->sourceType === InventoryActionSourceType::TODO){
			CodecHelper::writeBool($out, true);
			Byte::writeSigned($out, $data->windowId ?? throw new \InvalidArgumentException("Window ID required for source type " . $data->sourceType->name));
		}else{
			CodecHelper::writeBool($out, false);
		}

		CodecHelper::writeBool($out, true);
		if($data->sourceType === InventoryActionSourceType::WORLD){
			CodecHelper::writeBool($out, true);
			VarInt::writeUnsignedInt($out, $data->sourceFlags ?? 0);
		}else{
			CodecHelper::writeBool($out, false);
		}

		VarInt::writeUnsignedInt($out, $data->inventorySlot);
		$codec->write(ItemStackWrapper::class, $out, $data->oldItem);
		$codec->write(ItemStackWrapper::class, $out, $data->newItem);
	}
}