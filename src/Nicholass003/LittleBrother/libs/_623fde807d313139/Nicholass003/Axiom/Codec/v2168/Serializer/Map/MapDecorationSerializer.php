<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2168\Serializer\Map;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Map\MapDecoration;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

/**
 * v2168: the colour is a little-endian ARGB integer. The DTO keeps RGBA, as in older protocols.
 */
class MapDecorationSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : MapDecoration{
		$icon = Byte::readUnsigned($in);
		$rotation = Byte::readUnsigned($in);
		$xOffset = Byte::readUnsigned($in);
		$yOffset = Byte::readUnsigned($in);
		$label = CodecHelper::readString($in);
		$argb = LE::readUnsignedInt($in);

		return new MapDecoration(
			icon: $icon,
			rotation: $rotation,
			xOffset: $xOffset,
			yOffset: $yOffset,
			label: $label,
			colorRgba: (($argb & 0xffffff) << 8) | ($argb >> 24)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof MapDecoration);
		Byte::writeUnsigned($out, $data->icon);
		Byte::writeUnsigned($out, $data->rotation);
		Byte::writeUnsigned($out, $data->xOffset);
		Byte::writeUnsigned($out, $data->yOffset);
		CodecHelper::writeString($out, $data->label);
		LE::writeUnsignedInt($out, (($data->colorRgba & 0xff) << 24) | (($data->colorRgba >> 8) & 0xffffff));
	}
}