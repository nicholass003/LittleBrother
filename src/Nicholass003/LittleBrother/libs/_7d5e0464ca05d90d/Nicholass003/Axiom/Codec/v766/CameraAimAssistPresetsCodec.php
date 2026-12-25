<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v766;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Camera\CameraAimAssistCategories;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Camera\CameraAimAssistPreset;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\CameraAimAssistPresetsPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class CameraAimAssistPresetsCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : CameraAimAssistPresetsPacket{
        $pk = new CameraAimAssistPresetsPacket();
        $pk->categoryGroups = CodecHelper::readList($in, fn($i) => $codec->read(CameraAimAssistCategories::class, $i));
        $pk->categories = array_merge(...array_map(fn(CameraAimAssistCategories $group) => $group->categories, $pk->categoryGroups));
        $pk->presets = CodecHelper::readList($in, fn($i) => $codec->read(CameraAimAssistPreset::class, $i));
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof CameraAimAssistPresetsPacket);
        $groups = $pk->categoryGroups === [] && $pk->categories !== [] ? [new CameraAimAssistCategories("", $pk->categories)] : $pk->categoryGroups;
        CodecHelper::writeList($out, $groups, fn($o, $v) => $codec->write(CameraAimAssistCategories::class, $o, $v));
        CodecHelper::writeList($out, $pk->presets, fn($o, $v) => $codec->write(CameraAimAssistPreset::class, $o, $v));
    }
}