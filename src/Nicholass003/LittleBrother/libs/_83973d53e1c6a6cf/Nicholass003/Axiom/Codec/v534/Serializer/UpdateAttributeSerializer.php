<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v534\Serializer;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Entity\UpdateAttribute;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class UpdateAttributeSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : UpdateAttribute{
		$min = LE::readFloat($in);
		$max = LE::readFloat($in);
		$current = LE::readFloat($in);
		$default = LE::readFloat($in);
		$id = CodecHelper::readString($in);

		return new UpdateAttribute(
			id: $id,
			min: $min,
			max: $max,
			current: $current,
			defaultMin: $min,
			defaultMax: $max,
			default: $default,
			modifiers: []
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof UpdateAttribute);

		LE::writeFloat($out, $data->min);
		LE::writeFloat($out, $data->max);
		LE::writeFloat($out, $data->current);
		LE::writeFloat($out, $data->default);
		CodecHelper::writeString($out, $data->id);
	}
}