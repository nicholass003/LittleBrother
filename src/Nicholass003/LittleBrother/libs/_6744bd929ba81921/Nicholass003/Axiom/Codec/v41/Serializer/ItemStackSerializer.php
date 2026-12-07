<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\v41\Serializer;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use pmmp\encoding\BE;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use function strlen;

/**
 * Reference: PocketMine-MP bc3dca473, utils/BinaryStream.php getSlot() and putSlot()
 *
 * @since v41
 */
class ItemStackSerializer implements SerializerInterface{
    use StatelessForkable;

    public function read(ByteBufferReader $in, CodecType $codec) : ItemStack{
        $id = Binary::readShort($in);
        if($id <= 0){
            return new ItemStack(0, 0, 0, "");
        }
        $count = Binary::readByte($in);
        $damage = Binary::readShort($in);
        $nbt = $in->readByteArray(BE::readUnsignedShort($in));
        return new ItemStack($id, $count, $damage, $nbt);
    }

    public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
        assert($data instanceof ItemStack);
        if($data->id <= 0){
            Binary::writeShort($out, 0);
            return;
        }
        $nbtLength = strlen($data->nbt);
        if($nbtLength > 0xffff){
            throw new \InvalidArgumentException("Item NBT length $nbtLength exceeds the unsigned short prefix");
        }
        Binary::writeShort($out, $data->id);
        Binary::writeByte($out, $data->count);
        Binary::writeShort($out, $data->damage);
        BE::writeUnsignedShort($out, $nbtLength);
        $out->writeByteArray($data->nbt);
    }
}