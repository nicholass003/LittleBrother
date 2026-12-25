<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\Serializer;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\EntityLink;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\EntityLinkType;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class EntityLinkSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : EntityLink{
		return new EntityLink(
			fromActorUniqueId: CodecHelper::readActorUniqueId($in),
			toActorUniqueId: CodecHelper::readActorUniqueId($in),
			type: EntityLinkType::fromPacket(Byte::readUnsigned($in)),
			immediate: CodecHelper::readBool($in),
			causedByRider: CodecHelper::readBool($in),
			vehicleAngularVelocity: 0.0
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof EntityLink);

		CodecHelper::writeActorUniqueId($out, $data->fromActorUniqueId);
		CodecHelper::writeActorUniqueId($out, $data->toActorUniqueId);
		Byte::writeUnsigned($out, $data->type->toPacket());
		CodecHelper::writeBool($out, $data->immediate);
		CodecHelper::writeBool($out, $data->causedByRider);
	}
}