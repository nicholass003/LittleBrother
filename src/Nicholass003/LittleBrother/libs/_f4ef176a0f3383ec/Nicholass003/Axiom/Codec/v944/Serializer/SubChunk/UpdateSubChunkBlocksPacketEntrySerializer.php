<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\v944\Serializer\SubChunk;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\SubChunk\UpdateSubChunkBlocksPacketEntry;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class UpdateSubChunkBlocksPacketEntrySerializer implements SerializerInterface{
	use StatelessForkable;

    public function read(ByteBufferReader $in, CodecType $codec) : UpdateSubChunkBlocksPacketEntry{
        return new UpdateSubChunkBlocksPacketEntry(
            blockPosition: CodecHelper::readSignedBlockPosition($in),
            blockRuntimeId: VarInt::readUnsignedInt($in),
            flags: VarInt::readUnsignedInt($in),
            //note: the synced update actor unique ID is unsigned here, unlike the usual signed actor unique ID
            actorUniqueId: VarInt::readUnsignedLong($in),
            syncedUpdateType: VarInt::readUnsignedInt($in)
        );
    }

    public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
        assert($data instanceof UpdateSubChunkBlocksPacketEntry);

        CodecHelper::writeSignedBlockPosition($out, $data->blockPosition);
        VarInt::writeUnsignedInt($out, $data->blockRuntimeId);
        VarInt::writeUnsignedInt($out, $data->flags);
        VarInt::writeUnsignedLong($out, $data->actorUniqueId);
        VarInt::writeUnsignedInt($out, $data->syncedUpdateType);
    }
}