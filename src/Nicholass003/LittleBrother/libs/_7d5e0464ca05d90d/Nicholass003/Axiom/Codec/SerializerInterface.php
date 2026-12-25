<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

interface SerializerInterface{

    public function read(ByteBufferReader $in, CodecType $codec) : mixed;

    public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void;
}