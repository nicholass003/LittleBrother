<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\v41\Serializer;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Legacy\EntityMovement;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

/**
 * Reference: PocketMine-MP 05530bedc, protocol/MoveEntityPacket.php
 *
 * @since v41
 */
class EntityMovementSerializer implements SerializerInterface{
    use StatelessForkable;

    public function read(ByteBufferReader $in, CodecType $codec) : EntityMovement{
        return new EntityMovement(Binary::readLong($in), Binary::readFloat($in), Binary::readFloat($in), Binary::readFloat($in), Binary::readFloat($in), Binary::readFloat($in), Binary::readFloat($in));
    }

    public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
        assert($data instanceof EntityMovement);
        Binary::writeLong($out, $data->eid);
        foreach([$data->x, $data->y, $data->z, $data->yaw, $data->headYaw, $data->pitch] as $value){
            Binary::writeFloat($out, $value);
        }
    }
}