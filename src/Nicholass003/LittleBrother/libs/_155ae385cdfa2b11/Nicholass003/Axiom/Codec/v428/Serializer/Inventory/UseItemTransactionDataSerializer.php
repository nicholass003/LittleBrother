<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v428\Serializer\Inventory;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Inventory\NetworkInventoryAction;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Inventory\UseItemTransactionData;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\HandSlot;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\PredictedResult;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\TriggerType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class UseItemTransactionDataSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : UseItemTransactionData{
		$hasNetIds = CodecHelper::readBool($in);
		$actions = CodecHelper::readList($in, fn($in) => $codec->get(NetworkInventoryAction::class)->read($in, $codec, $hasNetIds));

		$actionType = VarInt::readUnsignedInt($in);
		$triggerType = TriggerType::UNKNOWN;
		$blockPosition = CodecHelper::readBlockPosition($in);
		$face = VarInt::readSignedInt($in);
		$hotbarSlot = VarInt::readSignedInt($in);
		$itemInHand = $codec->read(ItemStackWrapper::class, $in);
		$playerPosition = CodecHelper::readVec3($in);
		$clickPosition = CodecHelper::readVec3($in);
		$blockRuntimeId = VarInt::readUnsignedInt($in);
		$predictedResult = PredictedResult::FAILURE;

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
			$predictedResult,
			hasItemStackIds: $hasNetIds
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof UseItemTransactionData);

		$hasNetIds = $data->hasItemStackIds;
		foreach($data->actions as $action){
			$hasNetIds = $hasNetIds || $action->newItem->stackId !== 0;
		}
		CodecHelper::writeBool($out, $hasNetIds);
		CodecHelper::writeList($out, $data->actions, fn($out, $a) => $codec->get(NetworkInventoryAction::class)->write($out, $a, $codec, $hasNetIds));
		VarInt::writeUnsignedInt($out, $data->actionType);
		CodecHelper::writeBlockPosition($out, $data->blockPosition);
		VarInt::writeSignedInt($out, $data->face);
		VarInt::writeSignedInt($out, $data->hotbarSlot);
		$codec->write(ItemStackWrapper::class, $out, $data->itemInHand);
		CodecHelper::writeVec3($out, $data->playerPosition);
		CodecHelper::writeVec3($out, $data->clickPosition);
		VarInt::writeUnsignedInt($out, $data->blockRuntimeId);
	}
}