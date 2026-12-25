<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v428\Serializer\Inventory;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\MismatchTransactionData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\NetworkInventoryAction;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class MismatchTransactionDataSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : MismatchTransactionData{
		$hasNetIds = CodecHelper::readBool($in);
		$actions = CodecHelper::readList($in, fn($in) => $codec->get(NetworkInventoryAction::class)->read($in, $codec, $hasNetIds));
		if(count($actions) > 0){
			throw new \RuntimeException("Mismatch transaction should not have actions");
		}
		return new MismatchTransactionData($hasNetIds);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof MismatchTransactionData);
		$hasNetIds = $data->hasItemStackIds;
		foreach($data->actions as $action){
			$hasNetIds = $hasNetIds || $action->newItem->stackId !== 0;
		}
		CodecHelper::writeBool($out, $hasNetIds);
		CodecHelper::writeList($out, $data->actions, fn($out, $a) => $codec->get(NetworkInventoryAction::class)->write($out, $a, $codec, $hasNetIds));
	}
}