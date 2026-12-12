<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\v2225\Serializer\Sound;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Sound\AudioContentRegistrationEntry;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class AudioContentRegistrationEntrySerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : AudioContentRegistrationEntry{
		return new AudioContentRegistrationEntry(
			audioContentId: CodecHelper::readString($in),
			sharedMetadata: CodecHelper::readString($in),
			serverContent: CodecHelper::readString($in),
			playbackContent: CodecHelper::readString($in)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof AudioContentRegistrationEntry);

		CodecHelper::writeString($out, $data->audioContentId);
		CodecHelper::writeString($out, $data->sharedMetadata);
		CodecHelper::writeString($out, $data->serverContent);
		CodecHelper::writeString($out, $data->playbackContent);
	}
}