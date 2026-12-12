<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\v2259\Serializer\Attribute;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\AttributeValueFloat;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class AttributeValueFloatSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : AttributeValueFloat{
		return new AttributeValueFloat(
			value: LE::readFloat($in),
			operation: CodecHelper::readString($in),
			constraintMin: CodecHelper::readOptional($in, LE::readFloat(...)),
			constraintMax: CodecHelper::readOptional($in, LE::readFloat(...))
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof AttributeValueFloat);

		LE::writeFloat($out, $data->value);
		CodecHelper::writeString($out, $data->operation);
		CodecHelper::writeOptional($out, $data->constraintMin, LE::writeFloat(...));
		CodecHelper::writeOptional($out, $data->constraintMax, LE::writeFloat(...));
	}
}