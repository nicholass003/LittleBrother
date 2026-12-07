<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\v2168\Serializer\Inventory;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Inventory\InventoryTransactionChangedSlotsHack;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Inventory\UseItemTransactionData;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\ItemInteractionData;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

/**
 * Wire layout (v2168 to v2193): requestId, optional<list<changed slots>>, two dummy optionals, UseItemTransactionData.
 */
final class ItemInteractionDataSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : ItemInteractionData{
		$requestId = VarInt::readSignedInt($in);
		$changedSlots = CodecHelper::readOptional($in, fn(ByteBufferReader $in) => CodecHelper::readList($in, function(ByteBufferReader $in) : InventoryTransactionChangedSlotsHack{
			return new InventoryTransactionChangedSlotsHack(
				Byte::readUnsigned($in),
				CodecHelper::readList($in, fn($in) => Byte::readUnsigned($in))
			);
		}));
		CodecHelper::readDummyOptional($in);
		CodecHelper::readDummyOptional($in);
		$transactionData = $codec->read(UseItemTransactionData::class, $in);

		return new ItemInteractionData($requestId, $changedSlots, $transactionData);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof ItemInteractionData);

		VarInt::writeSignedInt($out, $data->requestId);
		CodecHelper::writeOptional($out, $data->requestChangedSlots, fn(ByteBufferWriter $out, array $slots) => CodecHelper::writeList($out, $slots, function(ByteBufferWriter $out, InventoryTransactionChangedSlotsHack $changed) : void{
			Byte::writeUnsigned($out, $changed->containerId);
			CodecHelper::writeList($out, $changed->changedSlotIndexes, fn($out, $index) => Byte::writeUnsigned($out, $index));
		}));
		CodecHelper::writeDummyOptional($out);
		CodecHelper::writeDummyOptional($out);
		$codec->write(UseItemTransactionData::class, $out, $data->transactionData);
	}
}