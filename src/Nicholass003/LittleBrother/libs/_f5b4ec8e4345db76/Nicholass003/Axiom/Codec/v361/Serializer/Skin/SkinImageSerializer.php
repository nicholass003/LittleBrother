<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v361\Serializer\Skin;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Skin\SkinImage;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use function strlen;

class SkinImageSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : SkinImage{
		$data = CodecHelper::readString($in);
		[$width, $height] = match(strlen($data)){
			0 => [0, 0],
			8192 => [64, 32],
			16384 => [64, 64],
			32768 => [128, 64],
			65536 => [128, 128],
			default => throw new \InvalidArgumentException("Unknown skin image size " . strlen($data))
		};
		return new SkinImage($width, $height, $data);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof SkinImage);

		CodecHelper::writeString($out, $data->data);
	}
}