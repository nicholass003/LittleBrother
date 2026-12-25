<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v408\Serializer\Inventory\StackResponse;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Inventory\StackResponse\ItemStackResponse;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Inventory\StackResponse\ItemStackResponseContainerInfo;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\ItemStackResponseResult;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class ItemStackResponseSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : ItemStackResponse{
		$result = CodecHelper::readBool($in) ? ItemStackResponseResult::OK : ItemStackResponseResult::ERROR;
		$requestId = VarInt::readSignedInt($in);
		$containerInfos = [];
		if($result === ItemStackResponseResult::OK){
			$containerInfos = CodecHelper::readList($in, fn($i) => $codec->read(ItemStackResponseContainerInfo::class, $i));
		}
		return new ItemStackResponse($result, $requestId, $containerInfos);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof ItemStackResponse);

		CodecHelper::writeBool($out, $data->result === ItemStackResponseResult::OK);
		VarInt::writeSignedInt($out, $data->requestId);
		if($data->result === ItemStackResponseResult::OK){
			CodecHelper::writeList($out, $data->containerInfos ?? [], fn($o, $v) => $codec->write(ItemStackResponseContainerInfo::class, $o, $v));
		}
	}
}