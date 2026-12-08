<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\v2168\Serializer;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\GatheringJoinInfo;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class GatheringJoinInfoSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : GatheringJoinInfo{
		return new GatheringJoinInfo(
			experienceId: CodecHelper::readUuid($in),
			experienceName: CodecHelper::readString($in),
			experienceWorldId: CodecHelper::readOptional($in, CodecHelper::readUuid(...)),
			experienceWorldName: CodecHelper::readOptional($in, CodecHelper::readString(...)),
			creatorId: CodecHelper::readString($in),
			targetId: CodecHelper::readOptional($in, CodecHelper::readUuid(...)),
			scenarioId: CodecHelper::readOptional($in, CodecHelper::readString(...)),
			serverId: CodecHelper::readOptional($in, CodecHelper::readString(...))
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof GatheringJoinInfo);

		CodecHelper::writeUuid($out, $data->experienceId);
		CodecHelper::writeString($out, $data->experienceName);
		CodecHelper::writeOptional($out, $data->experienceWorldId, CodecHelper::writeUuid(...));
		CodecHelper::writeOptional($out, $data->experienceWorldName, CodecHelper::writeString(...));
		CodecHelper::writeString($out, $data->creatorId);
		CodecHelper::writeOptional($out, $data->targetId, CodecHelper::writeUuid(...));
		CodecHelper::writeOptional($out, $data->scenarioId, CodecHelper::writeString(...));
		CodecHelper::writeOptional($out, $data->serverId, CodecHelper::writeString(...));
	}
}