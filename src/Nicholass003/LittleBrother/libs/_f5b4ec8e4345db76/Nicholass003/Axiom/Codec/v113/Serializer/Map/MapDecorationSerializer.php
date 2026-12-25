<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v113\Serializer\Map;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Map\MapDecoration;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class MapDecorationSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : MapDecoration{
		$rotationIcon = VarInt::readSignedInt($in);
		$xOffset = Byte::readUnsigned($in);
		$yOffset = Byte::readUnsigned($in);
		$label = CodecHelper::readString($in);
		$argb = LE::readUnsignedInt($in);
		return new MapDecoration(
			icon: $rotationIcon >> 4,
			rotation: $rotationIcon & 0x0f,
			xOffset: $xOffset,
			yOffset: $yOffset,
			label: $label,
			colorRgba: (($argb & 0xffffff) << 8) | ($argb >> 24)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof MapDecoration);

		VarInt::writeSignedInt($out, ($data->icon << 4) | ($data->rotation & 0x0f));
		Byte::writeUnsigned($out, $data->xOffset);
		Byte::writeUnsigned($out, $data->yOffset);
		CodecHelper::writeString($out, $data->label);
		LE::writeUnsignedInt($out, (($data->colorRgba & 0xff) << 24) | (($data->colorRgba >> 8) & 0xffffff));
	}
}