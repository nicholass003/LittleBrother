<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\v2259\Serializer;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\TransferPlayerUIOptions;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class TransferPlayerUIOptionsSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : TransferPlayerUIOptions{
		return new TransferPlayerUIOptions(
			titleText: CodecHelper::readOptional($in, CodecHelper::readString(...)),
			bodyText: CodecHelper::readOptional($in, CodecHelper::readString(...)),
			titleVisible: CodecHelper::readOptional($in, CodecHelper::readBool(...)),
			bodyVisible: CodecHelper::readOptional($in, CodecHelper::readBool(...)),
			cancelButtonText: CodecHelper::readOptional($in, CodecHelper::readString(...)),
			cancelButtonVisible: CodecHelper::readOptional($in, CodecHelper::readBool(...)),
			cancelButtonDelaySeconds: CodecHelper::readOptional($in, LE::readFloat(...))
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof TransferPlayerUIOptions);

		CodecHelper::writeOptional($out, $data->titleText, CodecHelper::writeString(...));
		CodecHelper::writeOptional($out, $data->bodyText, CodecHelper::writeString(...));
		CodecHelper::writeOptional($out, $data->titleVisible, CodecHelper::writeBool(...));
		CodecHelper::writeOptional($out, $data->bodyVisible, CodecHelper::writeBool(...));
		CodecHelper::writeOptional($out, $data->cancelButtonText, CodecHelper::writeString(...));
		CodecHelper::writeOptional($out, $data->cancelButtonVisible, CodecHelper::writeBool(...));
		CodecHelper::writeOptional($out, $data->cancelButtonDelaySeconds, LE::writeFloat(...));
	}
}