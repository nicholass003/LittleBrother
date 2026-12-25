<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v361\Serializer\Skin;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Skin\SkinData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Skin\SkinImage;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use function json_decode;
use function json_encode;
use const JSON_THROW_ON_ERROR;

class SkinDataSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec, ?string $skinId = null) : SkinData{
		$isPlayerSkin = $skinId !== null;
		$skinId ??= CodecHelper::readString($in);
		$skinImage = $codec->read(SkinImage::class, $in);
		$capeImage = $codec->read(SkinImage::class, $in);
		$geometryName = CodecHelper::readString($in);
		$geometryData = CodecHelper::readString($in);
		return new SkinData(
			skinId: $skinId,
			playFabId: '',
			resourcePatch: json_encode(['geometry' => ['default' => $geometryName]], JSON_THROW_ON_ERROR),
			skinImage: $skinImage,
			animations: [],
			capeImage: $capeImage,
			geometryData: $geometryData,
			geometryDataEngineVersion: '',
			animationData: '',
			capeId: '',
			fullSkinId: $skinId,
			armSize: '',
			skinColor: null,
			personaPieces: [],
			pieceTintColors: [],
			isVerified: true,
			isPremium: $isPlayerSkin && CodecHelper::readBool($in),
			isPersona: false,
			isPersonaCapeOnClassic: false,
			isPrimaryUser: true,
			isOverride: true
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec, bool $writeSkinId = true) : void{
		assert($data instanceof SkinData);

		if($writeSkinId){
			CodecHelper::writeString($out, $data->skinId);
		}
		$codec->write(SkinImage::class, $out, $data->skinImage);
		$codec->write(SkinImage::class, $out, $data->capeImage);
		CodecHelper::writeString($out, json_decode($data->resourcePatch, true)['geometry']['default'] ?? '');
		CodecHelper::writeString($out, $data->geometryData);
		if(!$writeSkinId){
			CodecHelper::writeBool($out, $data->isPremium);
		}
	}
}