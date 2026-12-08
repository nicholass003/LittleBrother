<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\v2193\Serializer\Inventory;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Inventory\NetworkInventoryAction;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Inventory\UseItemTransactionData;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Enum\HandSlot;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Enum\PredictedResult;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Enum\TriggerType;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class UseItemTransactionDataSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : UseItemTransactionData{
		$actions = CodecHelper::readList($in, fn($in) => $codec->read(NetworkInventoryAction::class, $in));

		$actionType = VarInt::readSignedInt($in);
		$triggerRaw = Byte::readUnsigned($in);
		$triggerType = TriggerType::safe($triggerRaw);
		if($triggerType === TriggerType::INVALID){
			throw new \RuntimeException("Invalid trigger type $triggerRaw");
		}
		$blockPosition = CodecHelper::readSignedBlockPosition($in);
		$face = Byte::readSigned($in);
		$hotbarSlot = VarInt::readSignedInt($in);
		$hand = HandSlot::fromPacket(Byte::readUnsigned($in));
		$itemInHand = $codec->read(ItemStackWrapper::class, $in);
		$playerPosition = CodecHelper::readVec3($in);
		$clickPosition = CodecHelper::readVec3($in);
		$blockRuntimeId = VarInt::readUnsignedInt($in);
		$predictedRaw = Byte::readUnsigned($in);
		$predictedResult = PredictedResult::safe($predictedRaw);
		if($predictedResult === PredictedResult::UNKNOWN){
			throw new \RuntimeException("Invalid predicted result $predictedRaw");
		}
		$clientCooldownState = Byte::readUnsigned($in);

		return new UseItemTransactionData(
			$actions,
			$actionType,
			$triggerType,
			$blockPosition,
			$face,
			$hotbarSlot,
			$hand,
			$itemInHand,
			$playerPosition,
			$clickPosition,
			$blockRuntimeId,
			$predictedResult,
			$clientCooldownState
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof UseItemTransactionData);

		CodecHelper::writeList($out, $data->actions, fn($out, $a) => $codec->write(NetworkInventoryAction::class, $out, $a));
		VarInt::writeSignedInt($out, $data->actionType);
		Byte::writeUnsigned($out, $data->triggerType->value);
		CodecHelper::writeSignedBlockPosition($out, $data->blockPosition);
		Byte::writeSigned($out, $data->face);
		VarInt::writeSignedInt($out, $data->hotbarSlot);
		Byte::writeUnsigned($out, $data->hand->toPacket());
		$codec->write(ItemStackWrapper::class, $out, $data->itemInHand ?? new ItemStackWrapper(0, new ItemStack(0, 0, 0, 0, '')));
		CodecHelper::writeVec3($out, $data->playerPosition);
		CodecHelper::writeVec3($out, $data->clickPosition);
		VarInt::writeUnsignedInt($out, $data->blockRuntimeId);
		Byte::writeUnsigned($out, $data->clientInteractPrediction->value);
		Byte::writeUnsigned($out, $data->clientCooldownState);
	}
}