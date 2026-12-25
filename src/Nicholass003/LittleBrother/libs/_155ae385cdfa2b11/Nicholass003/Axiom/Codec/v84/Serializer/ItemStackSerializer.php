<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v84\Serializer;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ItemStack;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pocketmine\nbt\LittleEndianNbtSerializer;
use function strlen;
use function substr;

class ItemStackSerializer implements SerializerInterface{
	use StatelessForkable;

	//length marker and version in front of the NBT
	private const NBT_OFFSET = 3;

	public function read(ByteBufferReader $in, CodecType $codec) : ItemStack{
		$id = Binary::readShort($in);
		if($id <= 0){
			return new ItemStack(0, 0, 0, 0, '');
		}
		$count = Binary::readByte($in);
		$meta = Binary::readShort($in);
		$nbtLength = LE::readUnsignedShort($in);
		$extra = new ByteBufferWriter();
		if($nbtLength === 0){
			LE::writeSignedShort($extra, 0);
		}else{
			LE::writeSignedShort($extra, -1);
			Byte::writeUnsigned($extra, 1);
			$extra->writeByteArray($in->readByteArray($nbtLength));
		}
		//can place on, can destroy
		LE::writeSignedInt($extra, 0);
		LE::writeSignedInt($extra, 0);
		return new ItemStack($id, $meta, $count, 0, $extra->getData());
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof ItemStack);

		if($data->id === 0){
			Binary::writeShort($out, 0);
			return;
		}
		Binary::writeShort($out, $data->id);
		Binary::writeByte($out, $data->count);
		Binary::writeShort($out, $data->meta);
		if(strlen($data->rawExtraData) < 2 || LE::unpackSignedShort(substr($data->rawExtraData, 0, 2)) === 0){
			LE::writeUnsignedShort($out, 0);
			return;
		}
		$offset = self::NBT_OFFSET;
		(new LittleEndianNbtSerializer())->read($data->rawExtraData, $offset);
		LE::writeUnsignedShort($out, $offset - self::NBT_OFFSET);
		$out->writeByteArray(substr($data->rawExtraData, self::NBT_OFFSET, $offset - self::NBT_OFFSET));
	}
}