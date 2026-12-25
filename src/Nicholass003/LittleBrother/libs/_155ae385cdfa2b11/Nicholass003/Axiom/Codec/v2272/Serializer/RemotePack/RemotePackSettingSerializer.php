<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\Serializer\RemotePack;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackDropdownOption;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackDropdownSetting;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackLabelSetting;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackMultiSelectSetting;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackSetting;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackSliderSetting;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackToggleSetting;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\RemotePackSettingType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class RemotePackSettingSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : RemotePackSetting{
		$type = RemotePackSettingType::fromOrdinal(VarInt::readUnsignedInt($in));

		$innerType = CodecHelper::readString($in);
		if($type->value !== $innerType){
			throw new \RuntimeException("Expected inner type {$type->value} for remote pack setting ordinal {$type->toOrdinal()}, got $innerType");
		}

		return match($type){
			RemotePackSettingType::LABEL => new RemotePackLabelSetting(
				text: CodecHelper::readString($in)
			),
			RemotePackSettingType::SLIDER => new RemotePackSliderSetting(
				name: CodecHelper::readString($in),
				text: CodecHelper::readString($in),
				min: LE::readFloat($in),
				max: LE::readFloat($in),
				step: LE::readFloat($in),
				default: LE::readFloat($in)
			),
			RemotePackSettingType::TOGGLE => new RemotePackToggleSetting(
				name: CodecHelper::readString($in),
				text: CodecHelper::readString($in),
				default: CodecHelper::readBool($in)
			),
			RemotePackSettingType::DROPDOWN => new RemotePackDropdownSetting(
				name: CodecHelper::readString($in),
				text: CodecHelper::readString($in),
				options: CodecHelper::readList($in, fn($in) => $codec->read(RemotePackDropdownOption::class, $in)),
				default: CodecHelper::readString($in)
			),
			RemotePackSettingType::MULTI_SELECT => new RemotePackMultiSelectSetting(
				name: CodecHelper::readString($in),
				text: CodecHelper::readString($in),
				options: CodecHelper::readList($in, fn($in) => $codec->read(RemotePackDropdownOption::class, $in)),
				defaults: CodecHelper::readList($in, CodecHelper::readString(...)),
				selectionText: CodecHelper::readString($in)
			),
		};
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof RemotePackSetting);

		VarInt::writeUnsignedInt($out, $data->type->toOrdinal());
		CodecHelper::writeString($out, $data->type->value);

		if($data instanceof RemotePackLabelSetting){
			CodecHelper::writeString($out, $data->text);
		}elseif($data instanceof RemotePackSliderSetting){
			CodecHelper::writeString($out, $data->name);
			CodecHelper::writeString($out, $data->text);
			LE::writeFloat($out, $data->min);
			LE::writeFloat($out, $data->max);
			LE::writeFloat($out, $data->step);
			LE::writeFloat($out, $data->default);
		}elseif($data instanceof RemotePackToggleSetting){
			CodecHelper::writeString($out, $data->name);
			CodecHelper::writeString($out, $data->text);
			CodecHelper::writeBool($out, $data->default);
		}elseif($data instanceof RemotePackDropdownSetting){
			CodecHelper::writeString($out, $data->name);
			CodecHelper::writeString($out, $data->text);
			CodecHelper::writeList($out, $data->options, fn($out, $v) => $codec->write(RemotePackDropdownOption::class, $out, $v));
			CodecHelper::writeString($out, $data->default);
		}elseif($data instanceof RemotePackMultiSelectSetting){
			CodecHelper::writeString($out, $data->name);
			CodecHelper::writeString($out, $data->text);
			CodecHelper::writeList($out, $data->options, fn($out, $v) => $codec->write(RemotePackDropdownOption::class, $out, $v));
			CodecHelper::writeList($out, $data->defaults, CodecHelper::writeString(...));
			CodecHelper::writeString($out, $data->selectionText);
		}else{
			throw new \InvalidArgumentException("Unknown remote pack setting class " . $data::class);
		}
	}
}