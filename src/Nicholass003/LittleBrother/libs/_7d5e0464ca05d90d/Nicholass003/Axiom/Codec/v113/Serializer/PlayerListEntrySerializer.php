<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v113\Serializer;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Transition\PlayerListEntry;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class PlayerListEntrySerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : PlayerListEntry{
		return new PlayerListEntry(
			uuid: CodecHelper::readUuid($in),
			actorUniqueId: CodecHelper::readActorUniqueId($in),
			username: CodecHelper::readString($in),
			skinId: CodecHelper::readString($in),
			skinData: CodecHelper::readString($in)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof PlayerListEntry);

		CodecHelper::writeUuid($out, $data->uuid);
		CodecHelper::writeActorUniqueId($out, $data->actorUniqueId);
		CodecHelper::writeString($out, $data->username);
		CodecHelper::writeString($out, $data->skinId);
		CodecHelper::writeString($out, $data->skinData);
	}
}