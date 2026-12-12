<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\v2259\Serializer\Chat;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Chat\SignedChat;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class SignedChatSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : SignedChat{
		return new SignedChat(
			keyId: CodecHelper::readString($in),
			senderId: CodecHelper::readString($in),
			messageId: CodecHelper::readString($in),
			scanText: CodecHelper::readString($in),
			redactedText: CodecHelper::readString($in),
			authorName: CodecHelper::readString($in),
			signature: CodecHelper::readString($in)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof SignedChat);

		CodecHelper::writeString($out, $data->keyId);
		CodecHelper::writeString($out, $data->senderId);
		CodecHelper::writeString($out, $data->messageId);
		CodecHelper::writeString($out, $data->scanText);
		CodecHelper::writeString($out, $data->redactedText);
		CodecHelper::writeString($out, $data->authorName);
		CodecHelper::writeString($out, $data->signature);
	}
}