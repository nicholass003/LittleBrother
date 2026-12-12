<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\v45\Serializer;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use function strlen;

/**
 * The length of item NBT is little endian since protocol 45.
 *
 * Reference: PocketMine-MP 05530bedc, utils/BinaryStream.php getSlot() and putSlot()
 *
 * @since v45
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
        $nbt = $in->readByteArray(LE::readUnsignedShort($in));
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
        LE::writeUnsignedShort($out, $nbtLength);
        $out->writeByteArray($data->nbt);
    }
}