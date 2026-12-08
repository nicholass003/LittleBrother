<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\v844\Serializer\Recipe;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\Recipe\IntIdMetaItemDescriptor;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class IntIdMetaItemDescriptorSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : IntIdMetaItemDescriptor{
		$id = LE::readSignedShort($in);
		return new IntIdMetaItemDescriptor(
			id: $id,
			meta: $id !== 0 ? LE::readSignedShort($in) : 0
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof IntIdMetaItemDescriptor);

		LE::writeSignedShort($out, $data->id);
		if($data->id !== 0){
			LE::writeSignedShort($out, $data->meta);
		}
	}
}