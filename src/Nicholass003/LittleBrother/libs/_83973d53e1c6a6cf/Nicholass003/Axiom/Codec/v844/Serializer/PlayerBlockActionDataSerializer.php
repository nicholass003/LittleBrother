<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v844\Serializer;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\PlayerBlockActionData;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\PlayerAction;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class PlayerBlockActionDataSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : PlayerBlockActionData{
		$type = VarInt::readSignedInt($in);
		return match(PlayerAction::fromPacket($type)){
			PlayerAction::STOP_BREAK => new PlayerBlockActionData(
				type: $type,
				position: null,
				face: null
			),
			PlayerAction::START_BREAK,
			PlayerAction::ABORT_BREAK,
			PlayerAction::CRACK_BREAK,
			PlayerAction::PREDICT_DESTROY_BLOCK,
			PlayerAction::CONTINUE_DESTROY_BLOCK => new PlayerBlockActionData(
				type: $type,
				position: CodecHelper::readSignedBlockPosition($in),
				face: VarInt::readSignedInt($in)
			),
			default => throw new \RuntimeException("Unexpected block action type $type")
		};
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof PlayerBlockActionData);
		VarInt::writeSignedInt($out, $data->type);
		//stop-break carries no block information before v2168
		if($data->type === PlayerAction::STOP_BREAK->value){
			return;
		}
		CodecHelper::writeSignedBlockPosition($out, $data->position ?? throw new \InvalidArgumentException("Block position required for block action type $data->type"));
		VarInt::writeSignedInt($out, $data->face ?? throw new \InvalidArgumentException("Face required for block action type $data->type"));
	}
}