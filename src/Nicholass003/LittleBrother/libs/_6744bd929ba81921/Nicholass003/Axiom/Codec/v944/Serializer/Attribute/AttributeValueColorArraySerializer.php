<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\v944\Serializer\Attribute;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\Common\Color;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\AttributeValueColorArray;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class AttributeValueColorArraySerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : AttributeValueColorArray{
		$red = LE::readUnsignedInt($in);
		$green = LE::readUnsignedInt($in);
		$blue = LE::readUnsignedInt($in);
		$alpha = LE::readUnsignedInt($in);
		return new AttributeValueColorArray(
			value: new Color(
				a: $alpha,
				r: $red,
				g: $green,
				b: $blue
			)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof AttributeValueColorArray);

		LE::writeUnsignedInt($out, $data->value->r);
		LE::writeUnsignedInt($out, $data->value->g);
		LE::writeUnsignedInt($out, $data->value->b);
		LE::writeUnsignedInt($out, $data->value->a);
	}
}