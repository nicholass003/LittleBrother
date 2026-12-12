<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v844\Serializer\Inventory;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Inventory\NetworkInventoryAction;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Inventory\UseItemTransactionData;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Enum\HandSlot;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Enum\PredictedResult;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Enum\TriggerType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class UseItemTransactionDataSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : UseItemTransactionData{
		$actions = CodecHelper::readList($in, fn($in) => $codec->read(NetworkInventoryAction::class, $in));

		$actionType = VarInt::readUnsignedInt($in);
		$triggerRaw = VarInt::readUnsignedInt($in);
		$triggerType = TriggerType::safe($triggerRaw);
		if($triggerType === TriggerType::INVALID){
			throw new \RuntimeException("Invalid trigger type $triggerRaw");
		}
		$blockPosition = CodecHelper::readBlockPosition($in);
		$face = VarInt::readSignedInt($in);
		$hotbarSlot = VarInt::readSignedInt($in);
		$itemInHand = $codec->read(ItemStackWrapper::class, $in);
		$playerPosition = CodecHelper::readVec3($in);
		$clickPosition = CodecHelper::readVec3($in);
		$blockRuntimeId = VarInt::readUnsignedInt($in);
		$predictedRaw = VarInt::readUnsignedInt($in);
		$predictedResult = PredictedResult::safe($predictedRaw);
		if($predictedResult === PredictedResult::UNKNOWN){
			throw new \RuntimeException("Invalid predicted result $predictedRaw");
		}

		return new UseItemTransactionData(
			$actions,
			$actionType,
			$triggerType,
			$blockPosition,
			$face,
			$hotbarSlot,
			HandSlot::MAINHAND,
			$itemInHand,
			$playerPosition,
			$clickPosition,
			$blockRuntimeId,
			$predictedResult
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof UseItemTransactionData);

		CodecHelper::writeList($out, $data->actions, fn($out, $a) => $codec->write(NetworkInventoryAction::class, $out, $a));
		VarInt::writeUnsignedInt($out, $data->actionType);
		VarInt::writeUnsignedInt($out, $data->triggerType->value);
		CodecHelper::writeBlockPosition($out, $data->blockPosition);
		VarInt::writeSignedInt($out, $data->face);
		VarInt::writeSignedInt($out, $data->hotbarSlot);
		$codec->write(ItemStackWrapper::class, $out, $data->itemInHand);
		CodecHelper::writeVec3($out, $data->playerPosition);
		CodecHelper::writeVec3($out, $data->clickPosition);
		VarInt::writeUnsignedInt($out, $data->blockRuntimeId);
		VarInt::writeUnsignedInt($out, $data->clientInteractPrediction->value);
	}
}