<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\v2225\Serializer\Map;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\Map\MapTrackedObject;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Enum\MapTrackedObjectType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

/**
 * Since v2225 the entity id and the block position are two independent optionals that are always present on the wire,
 * regardless of the object type.
 */
class MapTrackedObjectSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : MapTrackedObject{
		$rawType = LE::readUnsignedInt($in);
		$type = MapTrackedObjectType::safe($rawType);
		if($type === MapTrackedObjectType::UNKNOWN){
			throw new \RuntimeException("Unknown map object type $rawType");
		}

		return new MapTrackedObject(
			type: $type,
			actorUniqueId: CodecHelper::readOptional($in, CodecHelper::readActorUniqueId(...)),
			blockPosition: CodecHelper::readOptional($in, CodecHelper::readSignedBlockPosition(...))
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof MapTrackedObject);

		LE::writeUnsignedInt($out, $data->type->value);
		CodecHelper::writeOptional($out, $data->actorUniqueId, CodecHelper::writeActorUniqueId(...));
		CodecHelper::writeOptional($out, $data->blockPosition, CodecHelper::writeSignedBlockPosition(...));
	}
}