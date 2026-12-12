<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\v844\Serializer\Inventory;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\InventoryTransactionChangedSlotsHack;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class InventoryTransactionChangedSlotsHackSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : InventoryTransactionChangedSlotsHack{
		$containerId = Byte::readUnsigned($in);
		$changedSlotIndexes = CodecHelper::readList($in, Byte::readUnsigned(...));

		return new InventoryTransactionChangedSlotsHack(
			containerId: $containerId,
			changedSlotIndexes: $changedSlotIndexes
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof InventoryTransactionChangedSlotsHack);

		Byte::writeUnsigned($out, $data->containerId);
		CodecHelper::writeList($out, $data->changedSlotIndexes, Byte::writeUnsigned(...));
	}
}