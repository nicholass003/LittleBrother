<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\v2168\Serializer\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\GrindstoneStackRequestAction;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class GrindstoneStackRequestActionSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : GrindstoneStackRequestAction{
		$recipeId = LE::readUnsignedInt($in);
		$repetitions = Byte::readUnsigned($in);
		$repairCost = VarInt::readSignedInt($in);

		return new GrindstoneStackRequestAction(
			recipeId: $recipeId,
			repairCost: $repairCost,
			repetitions: $repetitions
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof GrindstoneStackRequestAction);

		LE::writeUnsignedInt($out, $data->recipeId);
		Byte::writeUnsigned($out, $data->repetitions);
		VarInt::writeSignedInt($out, $data->repairCost);
	}
}