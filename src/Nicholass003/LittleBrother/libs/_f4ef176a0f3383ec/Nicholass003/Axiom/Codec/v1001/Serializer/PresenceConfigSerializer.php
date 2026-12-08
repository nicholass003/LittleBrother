<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\v1001\Serializer;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\PresenceConfig;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

class PresenceConfigSerializer implements SerializerInterface{
    use StatelessForkable;

    public function read(ByteBufferReader $in, CodecType $codec) : PresenceConfig{
        return new PresenceConfig(
            experienceName: CodecHelper::readOptional($in, CodecHelper::readString(...)),
            worldName: CodecHelper::readOptional($in, CodecHelper::readString(...)),
            richPresenceId: CodecHelper::readString($in)
        );
    }

    public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
        assert($data instanceof PresenceConfig);

        CodecHelper::writeOptional($out, $data->experienceName, CodecHelper::writeString(...));
        CodecHelper::writeOptional($out, $data->worldName, CodecHelper::writeString(...));
        CodecHelper::writeString($out, $data->richPresenceId ?? "");
    }
}