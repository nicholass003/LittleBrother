<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v137\Serializer\Command;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Command\CommandOriginData;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\CommandOriginType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use function str_repeat;

class CommandOriginDataSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : CommandOriginData{
		$type = CommandOriginType::fromOrdinal(VarInt::readUnsignedInt($in));
		$requestId = CodecHelper::readString($in);

		$playerActorUniqueId = 0;
		if($type === CommandOriginType::DEV_CONSOLE || $type === CommandOriginType::TEST){
			$playerActorUniqueId = VarInt::readSignedLong($in);
		}

		return new CommandOriginData(
			type: $type,
			uuid: str_repeat("\0", 16),
			requestId: $requestId,
			playerActorUniqueId: $playerActorUniqueId
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof CommandOriginData);

		VarInt::writeUnsignedInt($out, $data->type->toOrdinal());
		CodecHelper::writeString($out, $data->requestId);

		if($data->type === CommandOriginType::DEV_CONSOLE || $data->type === CommandOriginType::TEST){
			VarInt::writeSignedLong($out, $data->playerActorUniqueId);
		}
	}
}