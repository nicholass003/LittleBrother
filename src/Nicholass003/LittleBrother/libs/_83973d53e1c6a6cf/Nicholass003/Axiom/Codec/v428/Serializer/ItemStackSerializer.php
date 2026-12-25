<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v428\Serializer;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Common\Serializer\NetworkNbtSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ItemStack;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;
use pocketmine\nbt\LittleEndianNbtSerializer;
use function strlen;

class ItemStackSerializer implements SerializerInterface{
	use StatelessForkable;

	public function __construct(
		private int $shieldId = 355
	){}

	public function read(ByteBufferReader $in, CodecType $codec) : ItemStack{
		$id = VarInt::readSignedInt($in);
		if($id === 0 || $id === -1){
			return new ItemStack($id, 0, 0, 0, '');
		}
		$aux = VarInt::readSignedInt($in);
		$extra = new ByteBufferWriter();
		$nbtLength = LE::readSignedShort($in);
		if($nbtLength === 0){
			LE::writeSignedShort($extra, 0);
		}else{
			LE::writeSignedShort($extra, -1);
			if($nbtLength === -1){
				Byte::writeUnsigned($extra, Byte::readUnsigned($in));
				$extra->writeByteArray((new LittleEndianNbtSerializer())->write((new NetworkNbtSerializer())->read(CodecHelper::readNbt($in))));
			}else{
				Byte::writeUnsigned($extra, 1);
				$extra->writeByteArray($in->readByteArray($nbtLength));
			}
		}
		//can place on, can destroy
		for($i = 0; $i < 2; ++$i){
			$count = VarInt::readSignedInt($in);
			LE::writeSignedInt($extra, $count);
			for($j = 0; $j < $count; ++$j){
				$block = CodecHelper::readString($in);
				LE::writeUnsignedShort($extra, strlen($block));
				$extra->writeByteArray($block);
			}
		}
		if($id === $this->shieldId){
			LE::writeSignedLong($extra, VarInt::readSignedLong($in));
		}
		return new ItemStack($id, $aux >> 8, $aux & 0xff, 0, $extra->getData());
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof ItemStack);

		VarInt::writeSignedInt($out, $data->id);
		if($data->id === 0 || $data->id === -1){
			return;
		}
		VarInt::writeSignedInt($out, ($data->meta << 8) | ($data->count & 0xff));
		$extra = new ByteBufferReader($data->rawExtraData);
		$nbtLength = $extra->getUnreadLength() > 0 ? LE::readSignedShort($extra) : 0;
		if($nbtLength === 0){
			LE::writeSignedShort($out, 0);
		}else{
			LE::writeSignedShort($out, -1);
			Byte::writeUnsigned($out, Byte::readUnsigned($extra));
			$offset = $extra->getOffset();
			CodecHelper::writeNbt($out, (new NetworkNbtSerializer())->write((new LittleEndianNbtSerializer())->read($data->rawExtraData, $offset)));
			$extra->setOffset($offset);
		}
		//can place on, can destroy
		for($i = 0; $i < 2; ++$i){
			$count = $extra->getUnreadLength() > 0 ? LE::readSignedInt($extra) : 0;
			VarInt::writeSignedInt($out, $count);
			for($j = 0; $j < $count; ++$j){
				CodecHelper::writeString($out, $extra->readByteArray(LE::readUnsignedShort($extra)));
			}
		}
		if($data->id === $this->shieldId){
			VarInt::writeSignedLong($out, $extra->getUnreadLength() > 0 ? LE::readSignedLong($extra) : 0);
		}
	}
}