<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v2272\Serializer\RemotePack;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackSettingsLocalization;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use function count;

class RemotePackSettingsLocalizationSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : RemotePackSettingsLocalization{
		$locKey = CodecHelper::readString($in);

		$values = [];
		for($i = 0, $count = VarInt::readUnsignedInt($in); $i < $count; ++$i){
			$values[CodecHelper::readString($in)] = CodecHelper::readString($in);
		}

		return new RemotePackSettingsLocalization($locKey, $values);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof RemotePackSettingsLocalization);

		CodecHelper::writeString($out, $data->locKey);

		VarInt::writeUnsignedInt($out, count($data->localizedValues));
		foreach($data->localizedValues as $key => $value){
			CodecHelper::writeString($out, (string) $key);
			CodecHelper::writeString($out, $value);
		}
	}
}