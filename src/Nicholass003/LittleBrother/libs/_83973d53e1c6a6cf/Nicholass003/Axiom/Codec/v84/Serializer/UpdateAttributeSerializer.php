<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v84\Serializer;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Entity\UpdateAttribute;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class UpdateAttributeSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : UpdateAttribute{
		$min = Binary::readFloat($in);
		$max = Binary::readFloat($in);
		$current = Binary::readFloat($in);
		return new UpdateAttribute(
			id: Binary::readString($in),
			min: $min,
			max: $max,
			current: $current,
			defaultMin: $min,
			defaultMax: $max,
			default: $current,
			modifiers: []
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof UpdateAttribute);

		Binary::writeFloat($out, $data->min);
		Binary::writeFloat($out, $data->max);
		Binary::writeFloat($out, $data->current);
		Binary::writeString($out, $data->id);
	}
}