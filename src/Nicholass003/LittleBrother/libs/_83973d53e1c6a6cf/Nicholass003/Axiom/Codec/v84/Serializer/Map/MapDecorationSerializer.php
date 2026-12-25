<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v84\Serializer\Map;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Map\MapDecoration;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class MapDecorationSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : MapDecoration{
		return new MapDecoration(
			icon: Binary::readByte($in),
			rotation: Binary::readByte($in),
			xOffset: Binary::readByte($in),
			yOffset: Binary::readByte($in),
			label: '',
			colorRgba: 0xffffffff
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof MapDecoration);

		Binary::writeByte($out, $data->icon);
		Binary::writeByte($out, $data->rotation);
		Binary::writeByte($out, $data->xOffset);
		Binary::writeByte($out, $data->yOffset);
	}
}