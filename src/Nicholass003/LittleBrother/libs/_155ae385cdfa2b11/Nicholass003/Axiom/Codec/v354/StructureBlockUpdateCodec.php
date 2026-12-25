<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v354;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Structure\StructureEditorData;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Structure\StructureSettings;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\StructureBlockType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\StructureBlockUpdatePacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class StructureBlockUpdateCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : StructureBlockUpdatePacket{
        $pk = new StructureBlockUpdatePacket();
        $pk->blockPosition = CodecHelper::readBlockPosition($in);
        $structureBlockType = StructureBlockType::fromPacket(VarInt::readUnsignedInt($in));
        $structureName = CodecHelper::readString($in);
        $structureDataField = CodecHelper::readString($in);
        $offset = CodecHelper::readBlockPosition($in);
        $dimensions = CodecHelper::readBlockPosition($in);
        $includeEntities = CodecHelper::readBool($in);
        $ignoreBlocks = CodecHelper::readBool($in);
        $includePlayers = CodecHelper::readBool($in);
        $pk->showAir = CodecHelper::readBool($in);
        $integrityValue = LE::readFloat($in);
        $integritySeed = VarInt::readUnsignedInt($in);
        $mirror = VarInt::readUnsignedInt($in);
        $rotation = VarInt::readUnsignedInt($in);
        $ignoreEntities = CodecHelper::readBool($in);
        $pk->ignoreStructureBlocks = CodecHelper::readBool($in);
        $pk->boundingBoxMin = CodecHelper::readSignedBlockPosition($in);
        $pk->boundingBoxMax = CodecHelper::readSignedBlockPosition($in);
        $showBoundingBox = CodecHelper::readBool($in);
        $pk->isPowered = CodecHelper::readBool($in);
        $pk->structureEditorData = new StructureEditorData(
            structureName: $structureName,
            filteredStructureName: null,
            structureDataField: $structureDataField,
            includePlayers: $includePlayers,
            showBoundingBox: $showBoundingBox,
            structureBlockType: $structureBlockType,
            structureSettings: new StructureSettings(
                paletteName: '',
                ignoreEntities: $ignoreEntities || !$includeEntities,
                ignoreBlocks: $ignoreBlocks,
                allowNonTickingChunks: false,
                dimensions: $dimensions,
                offset: $offset,
                lastTouchedByPlayerID: -1,
                rotation: $rotation,
                mirror: $mirror,
                animationMode: 0,
                animationSeconds: 0.0,
                integrityValue: $integrityValue,
                integritySeed: $integritySeed,
                pivot: new Vec3(0.0, 0.0, 0.0)
            ),
            structureRedstoneSaveMode: 0
        );
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof StructureBlockUpdatePacket);
        $editorData = $pk->structureEditorData;
        $settings = $editorData->structureSettings;
        $min = $pk->boundingBoxMin ?? new BlockPosition(
            $pk->blockPosition->x + $settings->offset->x,
            $pk->blockPosition->y + $settings->offset->y,
            $pk->blockPosition->z + $settings->offset->z
        );
        $max = $pk->boundingBoxMax ?? new BlockPosition(
            $min->x + $settings->dimensions->x,
            $min->y + $settings->dimensions->y,
            $min->z + $settings->dimensions->z
        );
        CodecHelper::writeBlockPosition($out, $pk->blockPosition);
        VarInt::writeUnsignedInt($out, $editorData->structureBlockType->toPacket());
        CodecHelper::writeString($out, $editorData->structureName);
        CodecHelper::writeString($out, $editorData->structureDataField);
        CodecHelper::writeBlockPosition($out, $settings->offset);
        CodecHelper::writeBlockPosition($out, $settings->dimensions);
        CodecHelper::writeBool($out, !$settings->ignoreEntities);
        CodecHelper::writeBool($out, $settings->ignoreBlocks);
        CodecHelper::writeBool($out, $editorData->includePlayers);
        CodecHelper::writeBool($out, $pk->showAir);
        LE::writeFloat($out, $settings->integrityValue);
        VarInt::writeUnsignedInt($out, $settings->integritySeed);
        VarInt::writeUnsignedInt($out, $settings->mirror);
        VarInt::writeUnsignedInt($out, $settings->rotation);
        CodecHelper::writeBool($out, $settings->ignoreEntities);
        CodecHelper::writeBool($out, $pk->ignoreStructureBlocks);
        CodecHelper::writeSignedBlockPosition($out, $min);
        CodecHelper::writeSignedBlockPosition($out, $max);
        CodecHelper::writeBool($out, $editorData->showBoundingBox);
        CodecHelper::writeBool($out, $pk->isPowered);
    }
}