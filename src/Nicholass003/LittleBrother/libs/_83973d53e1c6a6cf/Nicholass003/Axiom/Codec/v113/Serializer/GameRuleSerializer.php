<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v113\Serializer;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\BoolGameRule;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\FloatGameRule;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\GameRule;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\IntGameRule;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\GameRuleType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use pmmp\encoding\VarInt;

class GameRuleSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : GameRule{
		$type = GameRuleType::fromPacket(VarInt::readUnsignedInt($in));
		return match($type){
			GameRuleType::BOOL => $codec->read(BoolGameRule::class, $in),
			GameRuleType::INT => $codec->get(IntGameRule::class)->read($in, $codec, true),
			GameRuleType::FLOAT => $codec->read(FloatGameRule::class, $in),
			default => throw new DataDecodeException("Unknown game rule type $type->name")
		};
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof GameRule);

		if($data instanceof BoolGameRule){
			VarInt::writeUnsignedInt($out, GameRuleType::BOOL->toPacket());
			$codec->write(BoolGameRule::class, $out, $data);
		}elseif($data instanceof IntGameRule){
			VarInt::writeUnsignedInt($out, GameRuleType::INT->toPacket());
			$codec->get(IntGameRule::class)->write($out, $data, $codec, true);
		}elseif($data instanceof FloatGameRule){
			VarInt::writeUnsignedInt($out, GameRuleType::FLOAT->toPacket());
			$codec->write(FloatGameRule::class, $out, $data);
		}else{
			throw new \InvalidArgumentException("Unknown game rule " . $data::class);
		}
	}
}