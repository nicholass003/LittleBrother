<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v428\Serializer\Inventory;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Inventory\NetworkInventoryAction;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Inventory\NormalTransactionData;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class NormalTransactionDataSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : NormalTransactionData{
		$hasNetIds = CodecHelper::readBool($in);
		$actions = CodecHelper::readList($in, fn($in) => $codec->get(NetworkInventoryAction::class)->read($in, $codec, $hasNetIds));
		return new NormalTransactionData($actions, $hasNetIds);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof NormalTransactionData);
		$hasNetIds = $data->hasItemStackIds;
		foreach($data->actions as $action){
			$hasNetIds = $hasNetIds || $action->newItem->stackId !== 0;
		}
		CodecHelper::writeBool($out, $hasNetIds);
		CodecHelper::writeList($out, $data->actions, fn($out, $a) => $codec->get(NetworkInventoryAction::class)->write($out, $a, $codec, $hasNetIds));
	}
}