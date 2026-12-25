<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v282\Serializer\Scoreboard;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Score\ScoreboardIdentityPacketEntry;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class ScoreboardIdentityPacketEntrySerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec, bool $isRegister = false) : ScoreboardIdentityPacketEntry{
		return new ScoreboardIdentityPacketEntry(
			scoreboardId: VarInt::readSignedLong($in),
			uuid: $isRegister ? CodecHelper::readUuid($in) : null
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec, bool $isRegister = false) : void{
		assert($data instanceof ScoreboardIdentityPacketEntry);

		VarInt::writeSignedLong($out, $data->scoreboardId);
		if($isRegister){
			CodecHelper::writeUuid($out, $data->uuid ?? throw new \InvalidArgumentException("Protocols below 291 register an identity by the player uuid"));
		}
	}
}