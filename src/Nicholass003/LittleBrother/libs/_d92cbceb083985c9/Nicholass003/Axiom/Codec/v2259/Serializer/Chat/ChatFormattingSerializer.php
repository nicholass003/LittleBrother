<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v2259\Serializer\Chat;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Chat\ChatFormatting;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class ChatFormattingSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : ChatFormatting{
		return new ChatFormatting(
			namePrefix: CodecHelper::readOptional($in, CodecHelper::readString(...)),
			namePostfix: CodecHelper::readOptional($in, CodecHelper::readString(...)),
			messagePrefix: CodecHelper::readOptional($in, CodecHelper::readString(...)),
			messagePostfix: CodecHelper::readOptional($in, CodecHelper::readString(...))
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof ChatFormatting);

		CodecHelper::writeOptional($out, $data->namePrefix, CodecHelper::writeString(...));
		CodecHelper::writeOptional($out, $data->namePostfix, CodecHelper::writeString(...));
		CodecHelper::writeOptional($out, $data->messagePrefix, CodecHelper::writeString(...));
		CodecHelper::writeOptional($out, $data->messagePostfix, CodecHelper::writeString(...));
	}
}