<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v2272\Serializer\Attribute;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\AttributeValue;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\AttributeValueAtmosphere;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\AttributeValueBool;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\AttributeValueColor;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\AttributeValueFloat;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\AttributeValueLighting;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\AttributeValueString;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\AttributeValueType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class AttributeValueSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : AttributeValue{
		$type = AttributeValueType::fromPacket(VarInt::readUnsignedInt($in));
		return match($type){
			AttributeValueType::BOOL => $codec->read(AttributeValueBool::class, $in),
			AttributeValueType::FLOAT => $codec->read(AttributeValueFloat::class, $in),
			AttributeValueType::COLOR => $codec->read(AttributeValueColor::class, $in),
			AttributeValueType::STRING => $codec->read(AttributeValueString::class, $in),
			AttributeValueType::LIGHTING => $codec->read(AttributeValueLighting::class, $in),
			AttributeValueType::ATMOSPHERE => $codec->read(AttributeValueAtmosphere::class, $in)
		};
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof AttributeValue);

		VarInt::writeUnsignedInt($out, $data->type->toPacket());
		match($data->type){
			AttributeValueType::BOOL => $codec->write(AttributeValueBool::class, $out, $data),
			AttributeValueType::FLOAT => $codec->write(AttributeValueFloat::class, $out, $data),
			AttributeValueType::COLOR => $codec->write(AttributeValueColor::class, $out, $data),
			AttributeValueType::STRING => $codec->write(AttributeValueString::class, $out, $data),
			AttributeValueType::LIGHTING => $codec->write(AttributeValueLighting::class, $out, $data),
			AttributeValueType::ATMOSPHERE => $codec->write(AttributeValueAtmosphere::class, $out, $data),
		};
	}
}