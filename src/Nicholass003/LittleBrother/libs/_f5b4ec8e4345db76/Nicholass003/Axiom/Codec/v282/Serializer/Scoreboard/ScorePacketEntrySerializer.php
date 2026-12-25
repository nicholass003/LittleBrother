<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v282\Serializer\Scoreboard;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Score\ScorePacketEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\ScorePacketEntryType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class ScorePacketEntrySerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec, bool $isRemove = false) : ScorePacketEntry{
		$uuid = CodecHelper::readUuid($in);
		return new ScorePacketEntry(
			scoreboardId: 0,
			objectiveName: CodecHelper::readString($in),
			score: LE::readSignedInt($in),
			type: $isRemove ? ScorePacketEntryType::REMOVE : null,
			uuid: $uuid
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec, bool $isRemove = false) : void{
		assert($data instanceof ScorePacketEntry);

		CodecHelper::writeUuid($out, $data->uuid ?? throw new \InvalidArgumentException("Protocols below 291 identify a score by the player uuid"));
		CodecHelper::writeString($out, $data->objectiveName);
		LE::writeSignedInt($out, $data->score);
	}
}