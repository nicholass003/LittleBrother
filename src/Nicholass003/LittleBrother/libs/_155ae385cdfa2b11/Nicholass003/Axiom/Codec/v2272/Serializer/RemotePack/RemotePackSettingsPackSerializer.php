<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\Serializer\RemotePack;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackSetting;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackSettingsLocalization;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackSettingsPack;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;
use function count;
use function is_array;
use function is_bool;
use function is_float;
use function is_int;
use function is_string;

class RemotePackSettingsPackSerializer implements SerializerInterface{
	use StatelessForkable;

	private const VALUE_FLOAT = 0;
	private const VALUE_BOOL = 1;
	private const VALUE_STRING = 2;
	private const VALUE_STRING_LIST = 3;

	public function read(ByteBufferReader $in, CodecType $codec) : RemotePackSettingsPack{
		$packId = CodecHelper::readUuid($in);
		$packVersion = CodecHelper::readString($in);
		$contentId = CodecHelper::readString($in);
		$name = CodecHelper::readString($in);
		$description = CodecHelper::readString($in);
		$isMarketplaceItem = CodecHelper::readBool($in);
		$isPlatformLocked = CodecHelper::readBool($in);
		$isAddon = CodecHelper::readBool($in);
		$settingsDef = CodecHelper::readList($in, fn($in) => $codec->read(RemotePackSetting::class, $in));

		$settingsValues = [];
		for($i = 0, $count = VarInt::readUnsignedInt($in); $i < $count; ++$i){
			$key = CodecHelper::readString($in);
			$settingsValues[$key] = match($index = VarInt::readUnsignedInt($in)){
				self::VALUE_FLOAT => LE::readFloat($in),
				self::VALUE_BOOL => CodecHelper::readBool($in),
				self::VALUE_STRING => CodecHelper::readString($in),
				self::VALUE_STRING_LIST => CodecHelper::readList($in, CodecHelper::readString(...)),
				default => throw new \RuntimeException("Unknown remote pack setting value type $index"),
			};
		}

		$localizationKeys = CodecHelper::readList($in, fn($in) => $codec->read(RemotePackSettingsLocalization::class, $in));

		return new RemotePackSettingsPack(
			$packId,
			$packVersion,
			$contentId,
			$name,
			$description,
			$isMarketplaceItem,
			$isPlatformLocked,
			$isAddon,
			$settingsDef,
			$settingsValues,
			$localizationKeys
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof RemotePackSettingsPack);

		CodecHelper::writeUuid($out, $data->packId);
		CodecHelper::writeString($out, $data->packVersion);
		CodecHelper::writeString($out, $data->contentId);
		CodecHelper::writeString($out, $data->name);
		CodecHelper::writeString($out, $data->description);
		CodecHelper::writeBool($out, $data->isMarketplaceItem);
		CodecHelper::writeBool($out, $data->isPlatformLocked);
		CodecHelper::writeBool($out, $data->isAddon);
		CodecHelper::writeList($out, $data->settingsDef, fn($out, $v) => $codec->write(RemotePackSetting::class, $out, $v));

		VarInt::writeUnsignedInt($out, count($data->settingsValues));
		foreach($data->settingsValues as $key => $value){
			CodecHelper::writeString($out, (string) $key);
			if(is_float($value) || is_int($value)){
				VarInt::writeUnsignedInt($out, self::VALUE_FLOAT);
				LE::writeFloat($out, (float) $value);
			}elseif(is_bool($value)){
				VarInt::writeUnsignedInt($out, self::VALUE_BOOL);
				CodecHelper::writeBool($out, $value);
			}elseif(is_string($value)){
				VarInt::writeUnsignedInt($out, self::VALUE_STRING);
				CodecHelper::writeString($out, $value);
			}elseif(is_array($value)){
				VarInt::writeUnsignedInt($out, self::VALUE_STRING_LIST);
				CodecHelper::writeList($out, $value, CodecHelper::writeString(...));
			}else{
				throw new \InvalidArgumentException("Unsupported remote pack setting value for \"$key\"");
			}
		}

		CodecHelper::writeList($out, $data->localizationKeys, fn($out, $v) => $codec->write(RemotePackSettingsLocalization::class, $out, $v));
	}
}